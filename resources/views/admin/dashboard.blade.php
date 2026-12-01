<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin - Kelola Proyek</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="font-bold text-slate-900">Panel Portofolio</span>
                <span class="rounded-full bg-indigo-100 px-2 py-1 text-xs font-bold text-indigo-700">Admin</span>
            </div>
            <div class="flex items-center gap-3">
                <span id="admin-greeting" class="hidden text-sm text-slate-600 sm:inline">Halo, Admin</span>
                <button id="btn-logout" type="button" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold hover:bg-slate-100">Keluar (Logout)</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold">Kelola Koleksi Proyek</h1>
            <button id="btn-open-create-modal" type="button" class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white hover:bg-indigo-700">
                + Tambah Proyek Baru
            </button>
        </div>
        <div id="dashboard-alert" class="mt-5 hidden rounded-xl border px-4 py-3 text-sm font-semibold" role="status"></div>

        <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Judul Proyek</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Teknologi</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="projects-table-body">
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Memuat data proyek dari server...</td></tr>
                </tbody>
            </table>
        </div>
    </main>

    <div id="project-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-950/50 p-4" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
            <h2 id="modal-title" class="text-xl font-bold">Tambah Proyek Baru</h2>
            <form id="form-project" class="mt-5 space-y-4">
                <input id="project-id" type="hidden">
                <div>
                    <label for="judul_proyek" class="mb-1 block text-sm font-semibold">Judul Proyek</label>
                    <input id="judul_proyek" name="judul_proyek" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                </div>
                <div>
                    <label for="kategori" class="mb-1 block text-sm font-semibold">Kategori</label>
                    <select id="kategori" name="kategori" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        <option value="">Pilih kategori</option>
                        <option>Web App</option>
                        <option>Mobile App</option>
                        <option>RESTful API</option>
                        <option>UI/UX Design</option>
                    </select>
                </div>
                <div>
                    <label for="teknologi" class="mb-1 block text-sm font-semibold">Teknologi</label>
                    <input id="teknologi" name="teknologi" type="text" required placeholder="Laravel, Tailwind CSS, MySQL" class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                </div>
                <div>
                    <label for="deskripsi" class="mb-1 block text-sm font-semibold">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5"></textarea>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="link_demo" class="mb-1 block text-sm font-semibold">Link Demo</label>
                        <input id="link_demo" name="link_demo" type="url" class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                    </div>
                    <div>
                        <label for="link_github" class="mb-1 block text-sm font-semibold">Link GitHub</label>
                        <input id="link_github" name="link_github" type="url" class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                    </div>
                </div>
                <input id="gambar" name="gambar" type="hidden">
                <div class="flex justify-end gap-3 pt-2">
                    <button id="btn-close-modal" type="button" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold">Batal</button>
                    <button id="btn-save-project" type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white">Simpan Proyek</button>
                </div>
            </form>
        </div>
    </div>

    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 text-center shadow-2xl">
            <div class="text-4xl" aria-hidden="true">⚠️</div>
            <h2 class="mt-3 text-xl font-bold">Konfirmasi Hapus</h2>
            <p class="mt-2 text-sm text-slate-600">Apakah Anda yakin ingin menghapus proyek ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="mt-6 flex justify-center gap-3">
                <button id="btn-cancel-delete" type="button" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold">Batal</button>
                <button id="btn-confirm-delete" type="button" class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white">Ya, Hapus Sekarang</button>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
