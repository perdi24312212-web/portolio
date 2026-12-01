<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    protected function success(string $message, mixed $data, int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function error(string $message, int $status = 404): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => null,
        ], $status);
    }

    /**
     * Mengambil data profil publik utama.
     */
    public function profile(): JsonResponse
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return $this->error('Profile not found.');
        }

        return $this->success('Profile retrieved successfully.', [
            'id' => $profile->id,
            'name' => $profile->full_name,
            'title' => $profile->headline,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'bio' => $profile->bio,
            'avatar_url' => $profile->photo_url,
            'location' => $profile->location,
            'github_url' => $profile->github_url,
            'linkedin_url' => $profile->linkedin_url,
            'instagram_url' => $profile->instagram_url,
        ]);
    }

    /**
     * Mengambil daftar skill yang sudah diurutkan.
     */
    public function skills(): JsonResponse
    {
        $payload = Skill::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->map(fn (Skill $skill) => [
                'id' => $skill->id,
                'name' => $skill->name,
                'category' => $skill->category,
                'level' => $skill->level,
                'icon_class' => $skill->icon,
            ])
            ->all();

        return $this->success('Skills retrieved successfully.', [
            'total' => count($payload),
            'items' => $payload,
        ]);
    }

    /**
     * Mengambil daftar project dengan relasi skill.
     */
    public function projects(): JsonResponse
    {
        $payload = Project::query()
            ->with('skills')
            ->get()
            ->map(fn (Project $project) => [
                'id' => $project->id,
                'title' => $project->title,
                'slug' => $project->slug,
                'summary' => $project->summary,
                'description' => $project->description,
                'thumbnail_url' => $project->thumbnail_url,
                'demo_url' => $project->demo_url,
                'repo_url' => $project->github_url,
                'is_featured' => $project->is_featured,
                'skills' => $project->skills->map(fn (Skill $skill) => [
                    'id' => $skill->id,
                    'name' => $skill->name,
                    'category' => $skill->category,
                ])->all(),
            ])
            ->all();

        return $this->success('Projects retrieved successfully.', [
            'total' => count($payload),
            'items' => $payload,
        ]);
    }

    /**
     * Mengambil detail satu project berdasarkan slug.
     */
    public function projectDetail(string $slug): JsonResponse
    {
        try {
            $project = Project::query()
                ->with('skills')
                ->where('slug', $slug)
                ->firstOrFail();
        } catch (ModelNotFoundException) {
            return $this->error('Project not found.', 404);
        }

        return $this->success('Project detail retrieved successfully.', [
            'id' => $project->id,
            'title' => $project->title,
            'slug' => $project->slug,
            'summary' => $project->summary,
            'description' => $project->description,
            'thumbnail_url' => $project->thumbnail_url,
            'demo_url' => $project->demo_url,
            'repo_url' => $project->github_url,
            'is_featured' => $project->is_featured,
            'skills' => $project->skills->map(fn (Skill $skill) => [
                'id' => $skill->id,
                'name' => $skill->name,
                'category' => $skill->category,
            ])->all(),
        ]);
    }

    /**
     * Mengambil daftar pengalaman kerja dan pendidikan.
     */
    public function experiences(): JsonResponse
    {
        $payload = Experience::query()
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->get()
            ->map(fn (Experience $experience) => [
                'id' => $experience->id,
                'title' => $experience->title,
                'organization' => $experience->organization,
                'type' => $experience->type,
                'start_date' => $experience->start_date,
                'end_date' => $experience->end_date,
                'is_current' => $experience->is_current,
                'description' => $experience->description,
            ])
            ->all();

        return $this->success('Experiences retrieved successfully.', [
            'total' => count($payload),
            'items' => $payload,
        ]);
    }

    /**
     * Mengambil daftar sertifikat yang telah diterbitkan.
     */
    public function certificates(): JsonResponse
    {
        $payload = Certificate::query()
            ->orderByDesc('issued_date')
            ->get()
            ->map(fn (Certificate $certificate) => [
                'id' => $certificate->id,
                'title' => $certificate->title,
                'issuer' => $certificate->issuer,
                'issued_date' => $certificate->issued_date,
                'credential_url' => $certificate->credential_url,
                'description' => $certificate->description,
            ])
            ->all();

        return $this->success('Certificates retrieved successfully.', [
            'total' => count($payload),
            'items' => $payload,
        ]);
    }

    public function storeMessage(StoreMessageRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $cleanData = [
            'sender_name' => strip_tags($validated['sender_name']),
            'sender_email' => filter_var($validated['sender_email'], FILTER_SANITIZE_EMAIL),
            'subject' => strip_tags($validated['subject']),
            'body' => strip_tags($validated['body']),
        ];

        $message = Message::create($cleanData);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            'data' => [
                'id' => $message->id,
                'sender_name' => $message->sender_name,
                'sender_email' => $message->sender_email,
                'subject' => $message->subject,
                'body' => $message->body,
                'created_at' => $message->created_at->isoFormat('D MMMM Y, HH:mm'),
            ],
        ], 201);
    }

    public function skillsForFrontend(): JsonResponse
    {
        try {
            $skills = Skill::query()->orderBy('category')->orderBy('name')->get();
        } catch (QueryException) {
            $skills = collect();
        }

        if ($skills->isNotEmpty()) {
            $payload = $skills->map(fn ($skill) => [
                'nama_skill' => $skill->name,
                'tingkat_keahlian' => $skill->level,
            ])->values()->all();
        } else {
            $payload = [];
            foreach (config('portfolio.skills', []) as $category => $items) {
                foreach ($items as $skill) {
                    $payload[] = [
                        'nama_skill' => $skill['name'],
                        'tingkat_keahlian' => $skill['level'] >= 88 ? 'Advanced' : 'Intermediate',
                    ];
                }
            }
        }

        return response()->json(['data' => $payload]);
    }

    public function projectsForFrontend(): JsonResponse
    {
        try {
            $projects = Project::with('skills')->orderByDesc('is_featured')->latest()->get();
        } catch (QueryException) {
            $projects = collect();
        }

        if ($projects->isNotEmpty()) {
            $payload = $projects->map(fn ($project) => [
                'judul_proyek' => $project->judul_proyek ?: $project->title,
                'deskripsi' => $project->deskripsi ?: $project->description,
                'kategori' => $project->kategori ?: ($project->is_featured ? 'Unggulan' : 'Proyek'),
                'teknologi' => $project->teknologi
                    ? (json_decode((string) $project->teknologi, true) ?: array_map('trim', explode(',', (string) $project->teknologi)))
                    : $project->skills->pluck('name')->values()->all(),
                'gambar' => $project->gambar ?: $project->thumbnail_url,
                'link_demo' => $project->link_demo ?: $project->demo_url,
                'link_github' => $project->link_github ?: $project->github_url,
            ])->values()->all();
        } else {
            $payload = array_map(fn ($project) => [
                'judul_proyek' => $project['title'] ?? '',
                'deskripsi' => $project['description'] ?? '',
                'kategori' => $project['category'] ?? 'Proyek',
                'teknologi' => $project['tags'] ?? [],
                'gambar' => $project['thumbnail_url'] ?? null,
                'link_demo' => ($project['demo'] ?? '#') === '#' ? null : $project['demo'],
                'link_github' => ($project['repo'] ?? '#') === '#' ? null : $project['repo'],
            ], config('portfolio.projects', []));
        }

        return response()->json(['data' => $payload]);
    }

    public function certificatesForFrontend(): JsonResponse
    {
        try {
            $certificates = Certificate::query()->orderByDesc('issued_date')->get();
        } catch (QueryException) {
            $certificates = collect();
        }

        $payload = $certificates->isEmpty()
            ? []
            : $certificates->map(fn ($certificate) => [
                'nama_sertifikat' => $certificate->title,
                'penerbit' => $certificate->issuer,
                'tahun' => substr((string) $certificate->issued_date, 0, 4),
                'link_kredensial' => $certificate->credential_url,
            ])->values()->all();

        return response()->json(['data' => $payload]);
    }
}
