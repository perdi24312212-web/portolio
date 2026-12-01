console.log('Script portfolio.js dimuat');

const API_BASE_URL = (location.hostname === 'localhost' || location.hostname === '127.0.0.1')
    ? '/api'
    : '/api';

let allProjectsData = [];

const escapeHtml = (value) => String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const getSafeUrl = (value) => {
    if (!value || value === '#') return null;
    try {
        const url = new URL(value, location.origin);
        return ['http:', 'https:', 'mailto:'].includes(url.protocol) ? url.href : null;
    } catch (_) {
        return null;
    }
};

const renderSkeleton = (containerId, count = 3, type = 'card') => {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = Array.from({ length: count }, () => type === 'skill'
        ? '<div class="animate-pulse rounded-xl border border-slate-800 bg-slate-900 p-5"><div class="h-10 w-10 rounded-lg bg-slate-700"></div><div class="mt-4 h-4 w-2/3 rounded bg-slate-700"></div><div class="mt-3 h-3 w-1/3 rounded bg-slate-800"></div></div>'
        : '<div class="animate-pulse overflow-hidden rounded-xl border border-slate-800 bg-slate-900"><div class="h-40 bg-slate-800"></div><div class="p-5"><div class="h-5 w-3/4 rounded bg-slate-700"></div><div class="mt-4 h-3 rounded bg-slate-800"></div><div class="mt-2 h-3 w-5/6 rounded bg-slate-800"></div></div></div>'
    ).join('');
};

const renderEmpty = (containerId, message) => {
    const container = document.getElementById(containerId);
    if (container) container.innerHTML = `<p class="rounded-xl border border-slate-800 bg-slate-900 p-5 text-center text-slate-300">${escapeHtml(message)}</p>`;
};

const renderError = (containerId, message) => {
    const container = document.getElementById(containerId);
    if (container) container.innerHTML = `<p role="alert" class="rounded-xl border border-red-900/60 bg-red-950/30 p-5 text-red-400">${escapeHtml(message)}</p>`;
};

async function loadSkills() {
    renderSkeleton('skills-container', 6, 'skill');
    try {
        const response = await fetch(`${API_BASE_URL}/skills`, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error(`Gagal memuat keahlian (${response.status})`);
        const result = await response.json();
        const skills = result.data || [];
        if (!skills.length) {
            renderEmpty('skills-container', 'Belum ada keahlian yang tersedia.');
            return;
        }

        const levelColors = {
            Expert: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            Advanced: 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30'
        };

        document.getElementById('skills-container').innerHTML = skills.map((skill) => {
            const name = escapeHtml(skill.nama_skill);
            const level = escapeHtml(skill.tingkat_keahlian);
            const color = levelColors[skill.tingkat_keahlian] || 'bg-slate-700/40 text-slate-300 border-slate-600';
            const initial = escapeHtml(skill.nama_skill?.charAt(0)?.toUpperCase() || '?');
            return `<article class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <div class="flex items-center gap-4">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-indigo-600 font-bold text-white">${initial}</span>
                    <div>
                        <h3 class="font-bold text-white">${name}</h3>
                        <span class="mt-1 inline-flex rounded-full border px-2.5 py-1 text-xs ${color}">${level}</span>
                    </div>
                </div>
            </article>`;
        }).join('');
    } catch (error) {
        renderError('skills-container', error.message || 'Keahlian tidak dapat dimuat.');
    }
}

const parseTechnologies = (technology) => {
    if (Array.isArray(technology)) return technology;
    if (typeof technology !== 'string') return [];
    try {
        const parsed = JSON.parse(technology);
        if (Array.isArray(parsed)) return parsed;
    } catch (_) {}
    return technology.split(',').map((item) => item.trim()).filter(Boolean);
};

const renderProjectCards = (projects) => {
    const container = document.getElementById('projects-container');
    if (!container) return;
    if (!projects.length) {
        renderEmpty('projects-container', 'Tidak ada proyek yang cocok dengan pencarian.');
        return;
    }

    container.innerHTML = projects.map((project) => {
        const title = escapeHtml(project.judul_proyek);
        const description = escapeHtml(project.deskripsi);
        const category = escapeHtml(project.kategori || 'Proyek');
        const technologies = parseTechnologies(project.teknologi);
        const image = getSafeUrl(project.gambar) || 'https://images.unsplash.com/photo-1498050108023-c5249f4df085';
        const demo = getSafeUrl(project.link_demo);
        const github = getSafeUrl(project.link_github);
        const tags = technologies.map((item) => `<span class="rounded-md bg-slate-800 px-2 py-1 text-xs text-slate-300">${escapeHtml(item)}</span>`).join('');
        const demoButton = demo
            ? `<a href="${escapeHtml(demo)}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-bold text-white">Demo</a>`
            : '';
        const githubButton = github
            ? `<a href="${escapeHtml(github)}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-700 px-3 py-2 text-sm font-bold text-slate-200">GitHub</a>`
            : '';
        return `<article class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
            <div class="relative h-44">
                <img src="${escapeHtml(image)}" alt="Pratinjau ${title}" class="h-full w-full object-cover"
                     onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085'">
                <span class="absolute left-3 top-3 rounded-full bg-slate-950/90 px-3 py-1 text-xs font-bold text-indigo-300">${category}</span>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-bold">${title}</h3>
                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-400">${description}</p>
                <div class="mt-4 flex flex-wrap gap-2">${tags}</div>
                <div class="mt-5 flex gap-2">${demoButton}${githubButton}</div>
            </div>
        </article>`;
    }).join('');
};

async function loadProjects() {
    renderSkeleton('projects-container', 6);
    try {
        const response = await fetch(`${API_BASE_URL}/projects`, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error(`Gagal memuat proyek (${response.status})`);
        const result = await response.json();
        allProjectsData = result.data || [];
        if (!allProjectsData.length) {
            renderEmpty('projects-container', 'Belum ada proyek yang ditampilkan.');
            return;
        }
        renderProjectCards(allProjectsData);
    } catch (error) {
        renderError('projects-container', error.message || 'Proyek tidak dapat dimuat.');
    }
}

async function loadCertificates() {
    renderSkeleton('certificates-container', 2);
    try {
        const response = await fetch(`${API_BASE_URL}/certificates`, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error(`Gagal memuat sertifikat (${response.status})`);
        const result = await response.json();
        const certificates = result.data || [];
        if (!certificates.length) {
            renderEmpty('certificates-container', 'Belum ada sertifikat yang ditampilkan.');
            return;
        }
        document.getElementById('certificates-container').innerHTML = certificates.map((certificate) => {
            const name = escapeHtml(certificate.nama_sertifikat);
            const issuer = escapeHtml(certificate.penerbit);
            const year = escapeHtml(certificate.tahun);
            const credential = getSafeUrl(certificate.link_kredensial);
            const link = credential
                ? `<a href="${escapeHtml(credential)}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-block text-sm font-bold text-indigo-300">Lihat kredensial</a>`
                : '';
            return `<article class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <h3 class="font-bold text-white">${name}</h3>
                <p class="mt-2 text-sm text-slate-400">${issuer} · ${year}</p>${link}
            </article>`;
        }).join('');
    } catch (error) {
        renderError('certificates-container', error.message || 'Sertifikat tidak dapat dimuat.');
    }
}

async function loadGitHubStats(username) {
    const container = document.getElementById('github-stats-container');
    if (!container || !username) return;
    try {
        const response = await fetch(`https://api.github.com/users/${encodeURIComponent(username)}`, {
            headers: { Accept: 'application/vnd.github+json' }
        });
        if (!response.ok) return;
        const user = await response.json();
        const login = escapeHtml(user.login);
        const profileUrl = getSafeUrl(user.html_url);
        if (!profileUrl) return;
        const avatar = getSafeUrl(user.avatar_url);
        container.innerHTML = `<a href="${escapeHtml(profileUrl)}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-3 rounded-xl border border-slate-700 bg-slate-900 px-4 py-3">
            ${avatar ? `<img src="${escapeHtml(avatar)}" alt="@${login}" class="size-10 rounded-full">` : ''}
            <span><strong>@${login}</strong><span class="ml-3 text-sm text-slate-300">${Number(user.public_repos) || 0} repos · ${Number(user.followers) || 0} followers</span></span>
        </a>`;
    } catch (_) {}
}

const debounce = (func, wait) => {
    let timeoutId;
    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func(...args), wait);
    };
};

const showToast = (type, message) => {
    const toast = document.createElement('div');
    const color = type === 'success'
        ? 'border-emerald-500 bg-emerald-950 text-emerald-300'
        : 'border-red-500 bg-red-950 text-red-300';
    toast.className = `fixed bottom-5 left-1/2 z-50 w-[calc(100%-2rem)] max-w-md -translate-x-1/2 rounded-xl border px-4 py-3 text-sm font-semibold shadow-xl ${color}`;
    toast.setAttribute('role', 'status');
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
};

const resetFormErrors = () => {
    document.querySelectorAll('[id^="error-"]').forEach((element) => {
        element.textContent = '';
        element.classList.add('hidden');
    });
    document.querySelectorAll('#contact-form input, #contact-form textarea').forEach((field) => {
        field.classList.remove('border-red-500');
    });
};

const displayValidationErrors = (errors) => {
    Object.entries(errors || {}).forEach(([field, messages]) => {
        const errorElement = document.getElementById(`error-${field}`);
        const input = document.getElementById(field);
        if (errorElement) {
            errorElement.textContent = Array.isArray(messages) ? messages[0] : String(messages);
            errorElement.classList.remove('hidden');
        }
        input?.classList.add('border-red-500');
    });
};

const setSubmitLoading = (loading) => {
    const button = document.getElementById('submit-contact');
    const text = document.getElementById('submit-text');
    const spinner = document.getElementById('submit-spinner');
    if (!button) return;
    button.disabled = loading;
    text.textContent = loading ? 'Mengirim Pesan...' : 'Kirim Pesan';
    spinner?.classList.toggle('hidden', !loading);
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('Kontainer proyek:', document.getElementById('projects-container') !== null);
    loadSkills();
    loadProjects();
    loadCertificates();
    loadGitHubStats('perdi24312212');

    const search = document.getElementById('search-project');
    if (search) {
        const performSearch = debounce((value) => {
            const query = value.trim().toLowerCase();
            if (!query) {
                renderProjectCards(allProjectsData);
                return;
            }
            const filtered = allProjectsData.filter((project) => {
                const technologies = parseTechnologies(project.teknologi).join(' ');
                return [project.judul_proyek, project.deskripsi, technologies]
                    .some((text) => String(text || '').toLowerCase().includes(query));
            });
            renderProjectCards(filtered);
        }, 350);
        search.addEventListener('input', (event) => performSearch(event.target.value));
    }

    const form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            resetFormErrors();
            setSubmitLoading(true);
            const payload = Object.fromEntries(new FormData(form).entries());
            try {
                const response = await fetch(`${API_BASE_URL}/portfolio/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                let result = {};
                try {
                    result = await response.json();
                } catch (_) {}

                if (response.status === 201 || response.ok) {
                    form.reset();
                    showToast('success', 'Pesan berhasil dikirim.');
                } else if (response.status === 422) {
                    displayValidationErrors(result.errors || {});
                    showToast('error', 'Periksa kembali data formulir.');
                } else if (response.status === 429) {
                    showToast('error', 'Terlalu banyak pesan, tunggu 1 menit.');
                } else {
                    showToast('error', 'Terjadi kesalahan pada server.');
                }
            } catch (_) {
                showToast('error', 'Tidak dapat terhubung ke server.');
            } finally {
                setSubmitLoading(false);
            }
        });
    }
});
