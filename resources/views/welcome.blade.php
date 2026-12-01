<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portofolio Perdi - Pengembang web PHP dan Laravel">
    <title>Portofolio Perdi | PHP &amp; Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .lat6-shell { width: min(72rem, 100%); margin-inline: auto; padding-inline: 1.5rem; }
        .lat6-nav { display: flex; align-items: center; justify-content: space-between; min-height: 72px; }
        .lat6-nav-links { display: flex; flex-wrap: wrap; gap: 1rem; }
        .lat6-hero { min-height: 420px; display: grid; place-items: center; text-align: center; }
        .lat6-hero h1 { max-width: 760px; margin-inline: auto; }
        .lat6-grid-3 { display: grid; gap: 1.25rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .lat6-grid-2 { display: grid; gap: 1.25rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (max-width: 800px) {
            .lat6-shell { padding-inline: 1rem; }
            .lat6-nav { align-items: flex-start; gap: 0.75rem; padding-block: 1rem; }
            .lat6-nav-links { gap: 0.65rem; }
            .lat6-hero { min-height: 330px; }
            .lat6-grid-3, .lat6-grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="overflow-x-hidden bg-slate-950 text-slate-100">
    <header class="border-b border-slate-800 bg-slate-950/95">
        <nav class="lat6-shell lat6-nav" aria-label="Navigasi utama">
            <a href="#home" class="font-bold text-white">Perdi<span class="text-indigo-400">.dev</span></a>
            <div class="lat6-nav-links text-sm text-slate-300">
                <a href="#skills" class="hover:text-white">Keahlian</a>
                <a href="#projects" class="hover:text-white">Proyek</a>
                <a href="#contact" class="hover:text-white">Kontak</a>
                <a href="{{ url('/portfolio') }}" class="hover:text-white">Portofolio Lengkap</a>
            </div>
        </nav>
    </header>

    <main id="home" class="lat6-shell">
        <section class="mt-8 rounded-2xl border border-slate-800 bg-slate-900 p-5 sm:p-6" aria-labelledby="api-status-title">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 id="api-status-title" class="text-xl font-bold">API Status</h2>
                    <p class="mt-1 text-sm text-slate-300">
                        {{ config('portfolio.name') }} · NPM {{ config('portfolio.npm') }} · Laravel {{ app()->version() }}
                    </p>
                </div>
                <span class="w-fit rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                    REST API · GET
                </span>
            </div>
            <nav class="mt-4 flex flex-wrap gap-2 text-sm" aria-label="Endpoint API portofolio">
                <a class="rounded-lg bg-slate-800 px-3 py-2 text-indigo-300 hover:bg-slate-700" href="{{ url('/api/portfolio/profile') }}">Profile</a>
                <a class="rounded-lg bg-slate-800 px-3 py-2 text-indigo-300 hover:bg-slate-700" href="{{ url('/api/portfolio/skills') }}">Skills</a>
                <a class="rounded-lg bg-slate-800 px-3 py-2 text-indigo-300 hover:bg-slate-700" href="{{ url('/api/portfolio/projects') }}">Projects</a>
                <a class="rounded-lg bg-slate-800 px-3 py-2 text-indigo-300 hover:bg-slate-700" href="{{ url('/api/portfolio/experiences') }}">Experiences</a>
                <a class="rounded-lg bg-slate-800 px-3 py-2 text-indigo-300 hover:bg-slate-700" href="{{ url('/api/portfolio/certificates') }}">Certificates</a>
            </nav>
        </section>

        <section class="lat6-hero py-16 text-center sm:py-24">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-indigo-400">Portofolio Mahasiswa</p>
            <h1 class="mx-auto mt-4 max-w-3xl text-4xl font-black sm:text-6xl">Perdi - Web Developer</h1>
            <p class="mx-auto mt-5 max-w-2xl text-slate-300">Membangun aplikasi web modern menggunakan PHP, Laravel, MySQL, dan Tailwind CSS.</p>
        </section>

        <section id="skills" class="py-12">
            <h2 class="text-2xl font-bold">Keahlian</h2>
            <div id="skills-container" class="lat6-grid-3 mt-6" aria-live="polite"></div>
        </section>

        <section id="projects" class="py-12">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="text-2xl font-bold">Proyek</h2>
                <label class="w-full sm:max-w-xs">
                    <span class="sr-only">Cari proyek</span>
                    <input id="search-project" type="search" placeholder="Cari judul, deskripsi, atau teknologi..."
                           class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 text-sm text-white outline-none focus:border-indigo-500">
                </label>
            </div>
            <div id="projects-container" class="lat6-grid-3 mt-6" aria-live="polite"></div>
        </section>

        <section id="certificates" class="py-12">
            <h2 class="text-2xl font-bold">Sertifikat</h2>
            <div id="certificates-container" class="lat6-grid-2 mt-6" aria-live="polite"></div>
        </section>

        <section id="github" class="py-12">
            <h2 class="text-2xl font-bold">GitHub</h2>
            <div id="github-stats-container" class="mt-5" aria-live="polite"></div>
        </section>

        <section id="contact" class="py-12 sm:py-16">
            <div class="mx-auto max-w-2xl rounded-2xl border border-slate-800 bg-slate-900 p-5 sm:p-8">
                <h2 class="text-2xl font-bold">Hubungi Saya</h2>
                <form id="contact-form" class="mt-6 space-y-5" novalidate>
                    <div>
                        <label for="nama_pengirim" class="mb-2 block text-sm font-semibold">Nama</label>
                        <input id="nama_pengirim" name="nama_pengirim" type="text" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 outline-none focus:border-indigo-500">
                        <p id="error-nama_pengirim" class="mt-1 hidden text-sm text-red-400"></p>
                    </div>
                    <div>
                        <label for="email_pengirim" class="mb-2 block text-sm font-semibold">Email</label>
                        <input id="email_pengirim" name="email_pengirim" type="email" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 outline-none focus:border-indigo-500">
                        <p id="error-email_pengirim" class="mt-1 hidden text-sm text-red-400"></p>
                    </div>
                    <div>
                        <label for="subjek" class="mb-2 block text-sm font-semibold">Subjek</label>
                        <input id="subjek" name="subjek" type="text" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 outline-none focus:border-indigo-500">
                        <p id="error-subjek" class="mt-1 hidden text-sm text-red-400"></p>
                    </div>
                    <div>
                        <label for="isi_pesan" class="mb-2 block text-sm font-semibold">Pesan</label>
                        <textarea id="isi_pesan" name="isi_pesan" rows="5" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 outline-none focus:border-indigo-500"></textarea>
                        <p id="error-isi_pesan" class="mt-1 hidden text-sm text-red-400"></p>
                    </div>
                    <button id="submit-contact" type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-bold transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-70">
                        <span id="submit-spinner" class="hidden size-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span>
                        <span id="submit-text">Kirim Pesan</span>
                    </button>
                </form>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-800 py-8 text-center text-sm text-slate-400">
        &copy; {{ date('Y') }} Perdi. Dibangun dengan Laravel.
    </footer>

    <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>
