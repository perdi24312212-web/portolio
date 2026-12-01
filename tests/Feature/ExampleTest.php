<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('API Status');
    }

    public function test_portfolio_links_to_the_cv_download_route(): void
    {
        $response = $this->get('/portfolio');

        $response->assertOk()
            ->assertSee('href="'.route('cv.download', [], false).'"', false)
            ->assertSee('data-cv-download', false)
            ->assertSee('download="Perdi-CV.pdf"', false);
    }

    public function test_cv_download_route_returns_the_pdf_as_an_attachment(): void
    {
        $response = $this->get('/download-cv');

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=Perdi-CV.pdf');

        self::assertGreaterThan(0, (int) $response->headers->get('content-length'));
    }

    public function test_contact_honeypot_is_rejected(): void
    {
        $response = $this->from('/portfolio#contact')->post('/contact', [
            'name' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'subject' => 'Tes',
            'message' => 'Pesan pengujian yang cukup panjang.',
            'website' => 'spam.example',
        ]);

        $response->assertSessionHasErrors('website');
    }

    public function test_portfolio_page_contains_primary_sections(): void
    {
        $this->get('/portfolio')
            ->assertOk()
            ->assertSee('Tentang Saya', false)
            ->assertSee('Portofolio Karya', false)
            ->assertSee('Hubungi Saya', false)
            ->assertSee('data-theme-toggle', false);
    }

    public function test_profile_api_returns_a_success_response(): void
    {
        $this->preparePortfolioDatabase(true);

        $this->getJson('/api/portfolio/profile')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.name', 'Perdi')
            ->assertJsonMissingPath('data.created_at')
            ->assertJsonMissingPath('data.updated_at');
    }

    public function test_profile_api_returns_not_found_when_no_profile_exists(): void
    {
        $this->preparePortfolioDatabase();

        $this->getJson('/api/portfolio/profile')
            ->assertNotFound()
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('data', null);
    }

    public function test_database_errors_on_api_routes_return_a_json_service_unavailable_response(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        $this->get('/api/portfolio/profile')
            ->assertStatus(503)
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('data', null);
    }

    public function test_projects_api_supports_detail_and_not_found(): void
    {
        $this->preparePortfolioDatabase(true);

        $this->getJson('/api/portfolio/projects')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['total', 'items'],
            ])
            ->assertJsonMissingPath('data.items.0.created_at')
            ->assertJsonMissingPath('data.items.0.updated_at')
            ->assertJsonMissingPath('data.items.0.skills.0.created_at');

        $this->getJson('/api/portfolio/projects/restful-api-manajemen-pengguna')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'restful-api-manajemen-pengguna');

        $this->getJson('/api/portfolio/projects/project-tidak-ada')
            ->assertNotFound()
            ->assertJsonPath('status', 'error');
    }

    public function test_portfolio_seeder_is_repeatable_and_project_skill_rows_cascade_on_delete(): void
    {
        $this->preparePortfolioDatabase(true);
        $this->seed(PortfolioSeeder::class);

        self::assertDatabaseCount('profiles', 1);
        self::assertDatabaseCount('skills', 7);
        self::assertDatabaseCount('projects', 3);
        self::assertDatabaseCount('project_skill', 7);
        self::assertDatabaseCount('experiences', 2);
        self::assertDatabaseCount('certificates', 2);

        $projectId = DB::table('projects')->value('id');
        DB::table('projects')->where('id', $projectId)->delete();
        self::assertDatabaseMissing('project_skill', ['project_id' => $projectId]);

        $this->seed(PortfolioSeeder::class);

        self::assertDatabaseCount('profiles', 1);
        self::assertDatabaseCount('skills', 7);
        self::assertDatabaseCount('projects', 3);
        self::assertDatabaseCount('project_skill', 7);
        self::assertDatabaseCount('experiences', 2);
        self::assertDatabaseCount('certificates', 2);
    }

    public function test_remaining_portfolio_get_endpoints_return_the_standard_envelope(): void
    {
        $this->preparePortfolioDatabase(true);

        foreach (['skills', 'experiences', 'certificates'] as $endpoint) {
            $this->getJson('/api/portfolio/'.$endpoint)
                ->assertOk()
                ->assertJsonPath('status', 'success')
                ->assertJsonStructure([
                    'status',
                    'message',
                    'data' => ['total', 'items'],
                ])
                ->assertJsonMissingPath('data.items.0.created_at')
                ->assertJsonMissingPath('data.items.0.updated_at');
        }
    }

    private function preparePortfolioDatabase(bool $seed = false): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Artisan::call('migrate', ['--force' => true]);

        if ($seed) {
            $this->seed(PortfolioSeeder::class);
        }
    }

    public function test_latihan_6_api_aliases_return_data_shape(): void
    {
        $this->getJson('/api/skills')
            ->assertOk()
            ->assertJsonStructure(['data']);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data']);

        $this->getJson('/api/certificates')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_latihan_6_message_api_returns_validation_errors_as_json(): void
    {
        $this->postJson('/api/portfolio/messages', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'nama_pengirim',
                'email_pengirim',
                'isi_pesan',
            ]);
    }
}
