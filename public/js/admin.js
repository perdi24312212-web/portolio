const token = localStorage.getItem('admin_token');
const adminName = localStorage.getItem('admin_name');

if (!token) window.location.replace('/admin/login');

const escapeHtml = (value) => String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

let targetDeleteId = null;

const setModalVisible = (modal, visible) => {
    modal.classList.toggle('hidden', !visible);
    modal.classList.toggle('flex', visible);
};

const showDashboardAlert = (type, message) => {
    const alert = document.getElementById('dashboard-alert');
    if (!alert) return;
    alert.className = `mt-5 rounded-xl border px-4 py-3 text-sm font-semibold ${
        type === 'success'
            ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
            : 'border-red-200 bg-red-50 text-red-700'
    }`;
    alert.textContent = message;
    setTimeout(() => alert.classList.add('hidden'), 4000);
};

const authHeaders = () => ({
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
});

const parseTechnologies = (technology) => {
    if (Array.isArray(technology)) return technology;
    if (typeof technology !== 'string') return [];
    try {
        const parsed = JSON.parse(technology);
        if (Array.isArray(parsed)) return parsed;
    } catch (_) {}
    return technology.split(',').map((item) => item.trim()).filter(Boolean);
};

async function fetchAdminProjects() {
    const tbody = document.getElementById('projects-table-body');
    if (!tbody) return;
    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Memuat data proyek dari server...</td></tr>';

    try {
        const response = await fetch('/api/admin/projects', {
            headers: authHeaders()
        });

        if (response.status === 401) {
            localStorage.clear();
            window.location.replace('/admin/login');
            return;
        }
        if (!response.ok) throw new Error('Gagal memuat data');

        const result = await response.json();
        const projects = result.data || [];
        if (!projects.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada proyek. Klik tombol + Tambah Proyek Baru.</td></tr>';
            return;
        }

        tbody.innerHTML = projects.map((project) => {
            const title = escapeHtml(project.judul_proyek);
            const category = escapeHtml(project.kategori || '-');
            const technologies = parseTechnologies(project.teknologi)
                .map((item) => `<span class="mr-1 mt-1 inline-block rounded-md bg-slate-100 px-2 py-1 text-xs">${escapeHtml(item)}</span>`)
                .join('');
            const id = Number(project.id);
            return `<tr class="border-b border-slate-100 last:border-0">
                <td class="px-5 py-4 font-semibold">${title}</td>
                <td class="px-5 py-4"><span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">${category}</span></td>
                <td class="px-5 py-4">${technologies || '-'}</td>
                <td class="px-5 py-4 text-right">
                    <button type="button" onclick="openEditModal(${id})" class="mr-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">Edit</button>
                    <button type="button" onclick="openDeleteModal(${id})" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                </td>
            </tr>`;
        }).join('');
    } catch (_) {
        tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-red-600">Gagal memuat data dari server.</td></tr>';
    }
}

window.openEditModal = async (id) => {
    try {
        const response = await fetch(`/api/admin/projects/${id}`, { headers: authHeaders() });
        if (!response.ok) throw new Error('Gagal memuat detail');
        const result = await response.json();
        const project = result.data;

        document.getElementById('project-id').value = project.id;
        document.getElementById('judul_proyek').value = project.judul_proyek || '';
        document.getElementById('kategori').value = project.kategori || '';
        document.getElementById('teknologi').value = parseTechnologies(project.teknologi).join(', ');
        document.getElementById('deskripsi').value = project.deskripsi || '';
        document.getElementById('link_demo').value = project.link_demo || '';
        document.getElementById('link_github').value = project.link_github || '';
        document.getElementById('gambar').value = project.gambar || '';
        document.getElementById('modal-title').textContent = `Edit Proyek: ${project.judul_proyek || ''}`;
        setModalVisible(document.getElementById('project-modal'), true);
    } catch (_) {
        alert('Gagal memuat detail proyek untuk diedit.');
    }
};

window.openDeleteModal = (id) => {
    targetDeleteId = id;
    setModalVisible(document.getElementById('delete-modal'), true);
};

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('admin-greeting').textContent = `Halo, ${adminName || 'Admin'}`;

    document.getElementById('btn-logout').addEventListener('click', async () => {
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: authHeaders()
            });
        } finally {
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_name');
            window.location.replace('/admin/login');
        }
    });

    document.getElementById('btn-open-create-modal').addEventListener('click', () => {
        document.getElementById('form-project').reset();
        document.getElementById('project-id').value = '';
        document.getElementById('modal-title').textContent = 'Tambah Proyek Baru';
        setModalVisible(document.getElementById('project-modal'), true);
    });

    document.getElementById('btn-close-modal').addEventListener('click', () => {
        setModalVisible(document.getElementById('project-modal'), false);
    });

    document.getElementById('btn-cancel-delete').addEventListener('click', () => {
        targetDeleteId = null;
        setModalVisible(document.getElementById('delete-modal'), false);
    });

    document.getElementById('btn-confirm-delete').addEventListener('click', async () => {
        if (!targetDeleteId) return;
        const button = document.getElementById('btn-confirm-delete');
        button.disabled = true;
        try {
            const response = await fetch(`/api/admin/projects/${targetDeleteId}`, {
                method: 'DELETE',
                headers: authHeaders()
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Gagal menghapus proyek.');
            setModalVisible(document.getElementById('delete-modal'), false);
            targetDeleteId = null;
            showDashboardAlert('success', result.message);
            await fetchAdminProjects();
        } catch (error) {
            showDashboardAlert('error', error.message || 'Gagal menghapus proyek.');
        } finally {
            button.disabled = false;
        }
    });

    document.getElementById('form-project').addEventListener('submit', async (event) => {
        event.preventDefault();
        const projectId = document.getElementById('project-id').value;
        const isEdit = Boolean(projectId);
        const payload = {
            judul_proyek: document.getElementById('judul_proyek').value,
            kategori: document.getElementById('kategori').value,
            teknologi: document.getElementById('teknologi').value,
            deskripsi: document.getElementById('deskripsi').value,
            link_demo: document.getElementById('link_demo').value || null,
            link_github: document.getElementById('link_github').value || null,
            gambar: document.getElementById('gambar').value || null
        };

        const saveButton = document.getElementById('btn-save-project');
        saveButton.disabled = true;
        try {
            const response = await fetch(
                isEdit ? `/api/admin/projects/${projectId}` : '/api/admin/projects',
                {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: {
                        ...authHeaders(),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                }
            );
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Gagal menyimpan proyek.');

            setModalVisible(document.getElementById('project-modal'), false);
            showDashboardAlert('success', result.message);
            await fetchAdminProjects();
        } catch (error) {
            alert(error.message || 'Gagal menyimpan proyek.');
        } finally {
            saveButton.disabled = false;
        }
    });

    fetchAdminProjects();
});
