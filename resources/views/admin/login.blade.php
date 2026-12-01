<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <main class="grid min-h-screen place-items-center px-4">
        <section class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8">
            <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-indigo-100 text-3xl" aria-hidden="true">🛡️</div>
            <h1 class="mt-5 text-center text-2xl font-bold text-slate-900">Login Administrator</h1>
            <div id="login-error" class="mt-5 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"></div>
            <form id="form-login" class="mt-6 space-y-4">
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" placeholder="admin@demo.com" autocomplete="email" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>
                <button id="btn-login" type="submit" class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-70">
                    Masuk ke Dashboard
                </button>
            </form>
            <a href="/" class="mt-6 block text-center text-sm font-semibold text-slate-500 hover:text-indigo-600">← Kembali ke Halaman Utama Portofolio</a>
        </section>
    </main>
    <script>
        if (localStorage.getItem('admin_token')) window.location.replace('/admin/dashboard');

        const form = document.getElementById('form-login');
        const errorBox = document.getElementById('login-error');
        const button = document.getElementById('btn-login');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            errorBox.classList.add('hidden');
            button.disabled = true;
            button.textContent = 'Memverifikasi...';

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value
                    })
                });
                const data = await response.json();
                if (response.ok && data.status === 'success') {
                    localStorage.setItem('admin_token', data.data.token);
                    localStorage.setItem('admin_name', data.data.user.name);
                    window.location.replace('/admin/dashboard');
                    return;
                }
                errorBox.textContent = data.message || 'Login gagal. Periksa kembali email dan kata sandi.';
                errorBox.classList.remove('hidden');
            } catch (_) {
                errorBox.textContent = 'Gagal terhubung ke server backend.';
                errorBox.classList.remove('hidden');
            } finally {
                button.disabled = false;
                button.textContent = 'Masuk ke Dashboard';
            }
        });
    </script>
</body>
</html>
