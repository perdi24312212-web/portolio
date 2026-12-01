<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    private function rules(): array
    {
        return [
            'judul_proyek' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'kategori' => ['required', 'string', 'max:50'],
            'teknologi' => ['required'],
            'link_demo' => ['nullable', 'url'],
            'link_github' => ['nullable', 'url'],
            'gambar' => ['nullable', 'string'],
        ];
    }

    private function messages(): array
    {
        return [
            'judul_proyek.required' => 'Judul proyek wajib diisi.',
            'deskripsi.required' => 'Deskripsi proyek wajib diisi.',
            'deskripsi.min' => 'Deskripsi wajib berisi minimal 10 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'teknologi.required' => 'Teknologi proyek wajib diisi.',
            'link_demo.url' => 'Format tautan demo harus berupa URL valid (http/https).',
            'link_github.url' => 'Format tautan GitHub harus berupa URL valid (http/https).',
        ];
    }

    private function validatedPayload(Request $request): array
    {
        $validated = $request->validate($this->rules(), $this->messages());

        if (is_array($validated['teknologi'])) {
            $validated['teknologi'] = json_encode(array_values($validated['teknologi']), JSON_UNESCAPED_UNICODE);
        } else {
            $tags = array_values(array_filter(array_map('trim', explode(',', $validated['teknologi']))));
            $validated['teknologi'] = json_encode($tags, JSON_UNESCAPED_UNICODE);
        }

        $validated['link_demo'] = $validated['link_demo'] ?? null;
        $validated['link_github'] = $validated['link_github'] ?? null;
        $validated['gambar'] = $validated['gambar'] ?? null;
        $validated['title'] = $validated['judul_proyek'];
        $validated['summary'] = \Illuminate\Support\Str::limit($validated['deskripsi'], 160, '');
        $validated['description'] = $validated['deskripsi'];
        $validated['demo_url'] = $validated['link_demo'];
        $validated['github_url'] = $validated['link_github'];
        $validated['thumbnail_url'] = $validated['gambar'];

        return $validated;
    }

    private function projectPayload(Project $project): array
    {
        $technology = json_decode((string) $project->teknologi, true);
        if (! is_array($technology)) {
            $technology = array_values(array_filter(array_map('trim', explode(',', (string) $project->teknologi))));
        }

        return [
            'id' => $project->id,
            'judul_proyek' => $project->judul_proyek ?: $project->title,
            'deskripsi' => $project->deskripsi ?: $project->description,
            'kategori' => $project->kategori ?: 'Web App',
            'teknologi' => $technology,
            'gambar' => $project->gambar ?: $project->thumbnail_url,
            'link_demo' => $project->link_demo ?: $project->demo_url,
            'link_github' => $project->link_github ?: $project->github_url,
            'created_at' => $project->created_at,
            'updated_at' => $project->updated_at,
        ];
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $slug = $slug !== '' ? $slug : 'proyek';
        $baseSlug = $slug;
        $suffix = 2;

        while (
            Project::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function index(): JsonResponse
    {
        $projects = Project::query()->with('skills')->orderByDesc('created_at')->get();

        return response()->json([
            'status' => 'success',
            'data' => $projects->map(fn (Project $project) => $this->projectPayload($project))->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $this->validatedPayload($request);
        $payload['slug'] = $this->generateUniqueSlug($payload['judul_proyek']);
        $project = Project::create($payload);

        return response()->json([
            'status' => 'success',
            'message' => 'Proyek baru berhasil ditambahkan ke portofolio!',
            'data' => $this->projectPayload($project),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $project = Project::with('skills')->find($id);
        if (! $project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data proyek tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->projectPayload($project),
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $project = Project::find($id);
        if (! $project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data proyek tidak ditemukan.',
            ], 404);
        }

        $payload = $this->validatedPayload($request);
        $payload['slug'] = $this->generateUniqueSlug($payload['judul_proyek'], $project->id);
        $project->update($payload);

        return response()->json([
            'status' => 'success',
            'message' => 'Data proyek berhasil diperbarui!',
            'data' => $this->projectPayload($project->fresh()),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $project = Project::find($id);
        if (! $project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data proyek tidak ditemukan.',
            ], 404);
        }

        $title = $project->judul_proyek ?: $project->title;
        $project->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Proyek '{$title}' berhasil dihapus dari sistem.",
            'data' => null,
        ]);
    }
}
