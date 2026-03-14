// TaskFlow application with Laravel backend.

const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
const priorityOrder = { tinggi: 0, sedang: 1, rendah: 2 };
const priorityLabel = { tinggi: 'Tinggi', sedang: 'Sedang', rendah: 'Rendah' };
const categoryLabel = { kerja: 'Kerja', pribadi: 'Pribadi', belajar: 'Belajar', lainnya: 'Lainnya' };
const categoryIcon = { kerja: 'KR', pribadi: 'PR', belajar: 'BL', lainnya: 'LN' };

let tasks = window.__TASKFLOW_TASKS || [];
let deleteTargetId = null;
let deleteAllFlag = false;

const $ = (id) => document.getElementById(id);

function escapeHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}

function showToast(msg, type = 'success') {
    const container = $('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = msg;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

function isOverdue(deadline, completed) {
    if (!deadline || completed) return false;
    return new Date(deadline) < new Date(new Date().toDateString());
}

function formatDate(dateStr) {
    if (!dateStr) return 'Tanpa deadline';
    return new Date(dateStr).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

async function api(url, method = 'GET', body = null) {
    const options = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF,
        },
    };

    if (body) {
        options.body = JSON.stringify(body);
    }

    const response = await fetch(url, options);
    const payload = await response.json();

    if (!response.ok) {
        throw payload;
    }

    return payload;
}

function updateStats() {
    const total = tasks.length;
    const done = tasks.filter((task) => task.completed).length;
    const overdue = tasks.filter((task) => isOverdue(task.deadline, task.completed)).length;
    const pending = total - done;
    const pct = total ? Math.round((done / total) * 100) : 0;

    $('statTotal').textContent = total;
    $('statDone').textContent = done;
    $('statPending').textContent = pending;
    $('statOverdue').textContent = overdue;
    $('progressPct').textContent = `${pct}%`;
    $('progressBar').style.width = `${pct}%`;
}

function getFilteredTasks() {
    const search = $('searchInput').value.trim().toLowerCase();
    const filterPriority = $('filterPriority').value;
    const filterCategory = $('filterCategory').value;
    const filterStatus = $('filterStatus').value;

    return tasks.filter((task) => {
        if (search && !task.title.toLowerCase().includes(search) && !(task.description || '').toLowerCase().includes(search)) {
            return false;
        }

        if (filterPriority && task.priority !== filterPriority) return false;
        if (filterCategory && task.category !== filterCategory) return false;
        if (filterStatus === 'completed' && !task.completed) return false;
        if (filterStatus === 'pending' && task.completed) return false;

        return true;
    });
}

function renderTasks() {
    updateStats();

    const filtered = getFilteredTasks().sort((a, b) => {
        if (a.completed !== b.completed) return a.completed ? 1 : -1;
        if (a.is_pinned !== b.is_pinned) return a.is_pinned ? -1 : 1;
        if (priorityOrder[a.priority] !== priorityOrder[b.priority]) {
            return priorityOrder[a.priority] - priorityOrder[b.priority];
        }

        return new Date(b.created_at) - new Date(a.created_at);
    });

    const list = $('taskList');

    if (!filtered.length) {
        list.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">0</div>
                <h3>Belum ada tugas</h3>
                <p>Tambahkan tugas baru atau ubah filter pencarian.</p>
            </div>`;
        return;
    }

    list.innerHTML = filtered.map((task) => {
        const overdue = isOverdue(task.deadline, task.completed);
        const deadlineText = task.deadline
            ? `${overdue ? 'Terlambat' : 'Deadline'}: ${formatDate(task.deadline)}`
            : 'Tanpa deadline';

        const commentsHtml = (task.comments || []).map((comment) => `
            <div class="comment-item">
                <span class="comment-author">${escapeHtml(comment.user_name || 'Pengguna')}</span>:
                <span class="comment-text">${escapeHtml(comment.content)}</span>
                <span class="comment-date" style="font-size: 10px; opacity: 0.6; margin-left: 6px;">${comment.created_at}</span>
                <button onclick="window.TaskFlow.deleteComment(${comment.id}, ${task.id})" class="btn-ghost" style="color: var(--danger); font-size: 10px; padding: 0 4px; display: inline-block;">Hapus</button>
            </div>
        `).join('');

        return `
        <article class="task-card ${task.completed ? 'completed' : ''} priority-${task.priority}" style="animation: fadeIn 0.4s ease forwards;">
            <div class="task-head">
                <h3 class="task-card-title">
                    <button class="btn-ghost" onclick="window.TaskFlow.togglePin(${task.id})" style="padding: 0 4px; font-size: 12px; margin-right: 4px;" title="Pin Tugas">
                        ${task.is_pinned ? 'Lepas Pin' : 'Pin'}
                    </button>
                    ${task.completed ? '[Selesai] ' : ''}${escapeHtml(task.title)}
                </h3>
                <div class="badge-row">
                    <span class="badge badge-priority-${task.priority}">${priorityLabel[task.priority]}</span>
                    <span class="badge badge-category">${categoryIcon[task.category] || ''} ${categoryLabel[task.category]}</span>
                </div>
            </div>
            ${task.description ? `<p class="task-desc">${escapeHtml(task.description)}</p>` : ''}

            <div class="task-comments" style="margin: 12px 0; padding: 10px; background: rgba(0,0,0,0.1); border-radius: var(--radius-sm); font-size: 13px;">
                <div style="font-weight: 600; margin-bottom: 6px; color: var(--ink-muted);">Catatan Progress</div>
                <div class="comment-list" style="margin-bottom: 8px;">
                    ${commentsHtml || '<div style="opacity: 0.5; font-style: italic;">Belum ada catatan...</div>'}
                </div>
                <div style="display: flex; gap: 8px;">
                    <input type="text" id="commentInput_${task.id}" class="form-input" style="padding: 6px 10px; font-size: 12px; height: auto;" placeholder="Tulis catatan...">
                    <button onclick="window.TaskFlow.addComment(${task.id})" class="btn btn-primary btn-sm" style="padding: 4px 10px;">Post</button>
                </div>
            </div>

            <div class="task-footer">
                <div class="task-date ${overdue ? 'overdue' : ''}">
                    ${deadlineText} &nbsp;|&nbsp; Dibuat: ${formatDate(task.created_at)}
                </div>
                <div class="task-actions">
                    <button class="btn btn-sm ${task.completed ? 'btn-ghost' : 'btn-success'}" onclick="window.TaskFlow.toggleComplete(${task.id})">
                        ${task.completed ? 'Batal' : 'Selesai'}
                    </button>
                    <button class="btn btn-sm btn-primary" onclick="window.TaskFlow.editTask(${task.id})">Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="window.TaskFlow.confirmDelete(${task.id})">Hapus</button>
                </div>
            </div>
        </article>`;
    }).join('');
}

function handleFormSubmit(e) {
    e.preventDefault();

    const editId = $('editId').value;
    const btn = $('btnSubmit');
    const originalText = btn.textContent;
    const data = {
        title: $('inputTitle').value.trim(),
        description: $('inputDesc').value.trim(),
        priority: $('inputPriority').value,
        category: $('inputCategory').value,
        deadline: $('inputDeadline').value || null,
    };

    if (!data.title) return;

    btn.classList.add('loading');
    btn.innerHTML = '<span class="spinner"></span> Menyimpan...';

    const finalize = () => {
        btn.classList.remove('loading');
        btn.textContent = originalText;
        renderTasks();
    };

    const submit = async () => {
        try {
            if (editId) {
                const res = await api(`/tasks/${editId}`, 'PUT', data);
                const idx = tasks.findIndex((task) => task.id == editId);

                if (idx > -1) {
                    tasks[idx] = {
                        ...tasks[idx],
                        ...data,
                        deadline: res.task.deadline ? res.task.deadline.split('T')[0] : null,
                    };
                }

                showToast(res.message, 'info');
                cancelEdit();
            } else {
                const res = await api('/tasks', 'POST', data);
                tasks.push({
                    id: res.task.id,
                    title: res.task.title,
                    description: res.task.description || '',
                    priority: res.task.priority,
                    category: res.task.category,
                    deadline: res.task.deadline ? res.task.deadline.split('T')[0] : null,
                    completed: res.task.completed,
                    is_pinned: res.task.is_pinned,
                    comments: [],
                    created_at: res.task.created_at ? res.task.created_at.split('T')[0] : new Date().toISOString().split('T')[0],
                });
                showToast(res.message);
                $('taskForm').reset();
                $('inputPriority').value = 'sedang';
            }
        } catch (err) {
            showToast(err.message || 'Terjadi kesalahan!', 'danger');
        } finally {
            finalize();
        }
    };

    submit();
}

function editTask(id) {
    const task = tasks.find((item) => item.id === id);
    if (!task) return;

    $('editId').value = task.id;
    $('inputTitle').value = task.title;
    $('inputDesc').value = task.description || '';
    $('inputPriority').value = task.priority;
    $('inputCategory').value = task.category;
    $('inputDeadline').value = task.deadline || '';
    $('formTitle').innerHTML = '<span class="icon">Edit</span> Edit Tugas';
    $('btnSubmit').textContent = 'Update';
    $('btnCancel').style.display = 'inline-flex';
    $('inputTitle').focus();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function cancelEdit() {
    $('editId').value = '';
    $('taskForm').reset();
    $('inputPriority').value = 'sedang';
    $('formTitle').innerHTML = '<span class="icon">+</span> Tambah Tugas Baru';
    $('btnSubmit').textContent = 'Simpan';
    $('btnCancel').style.display = 'none';
}

async function toggleComplete(id) {
    try {
        const res = await api(`/tasks/${id}/toggle`, 'PATCH');
        const task = tasks.find((item) => item.id === id);
        if (task) task.completed = res.task.completed;
        showToast(res.message, 'info');
        renderTasks();
    } catch (err) {
        showToast(err.message || 'Gagal mengubah status!', 'danger');
    }
}

async function togglePin(id) {
    try {
        const res = await api(`/tasks/${id}/pin`, 'PATCH');
        const task = tasks.find((item) => item.id === id);
        if (task) task.is_pinned = res.task.is_pinned;
        renderTasks();
    } catch (err) {
        showToast(err.message || 'Gagal pin tugas!', 'danger');
    }
}

async function addComment(taskId) {
    const input = $(`commentInput_${taskId}`);
    const content = input.value.trim();
    if (!content) return;

    try {
        const res = await api(`/tasks/${taskId}/comments`, 'POST', { content });
        const task = tasks.find((item) => item.id === taskId);

        if (task) {
            if (!task.comments) task.comments = [];
            task.comments.unshift({
                id: res.comment.id,
                content: res.comment.content,
                user_name: res.comment.user?.name || 'Pengguna',
                created_at: 'Baru saja',
            });
        }

        input.value = '';
        showToast(res.message, 'success');
        renderTasks();
    } catch (err) {
        showToast(err.message || 'Gagal menambahkan komentar!', 'danger');
    }
}

async function deleteComment(commentId, taskId) {
    if (!confirm('Hapus catatan ini?')) return;

    try {
        const res = await api(`/comments/${commentId}`, 'DELETE');
        const task = tasks.find((item) => item.id === taskId);

        if (task?.comments) {
            task.comments = task.comments.filter((comment) => comment.id !== commentId);
        }

        showToast(res.message, 'info');
        renderTasks();
    } catch (err) {
        showToast(err.message || 'Gagal menghapus komentar!', 'danger');
    }
}

function confirmDelete(id) {
    deleteTargetId = id;
    deleteAllFlag = false;
    $('deleteMsg').textContent = 'Apakah Anda yakin ingin menghapus tugas ini?';
    $('deleteModal').classList.add('active');
}

function confirmDeleteAll() {
    if (!tasks.length) {
        showToast('Tidak ada tugas untuk dihapus.', 'danger');
        return;
    }

    deleteAllFlag = true;
    $('deleteMsg').textContent = `Hapus SEMUA ${tasks.length} tugas? Tindakan ini tidak dapat dibatalkan!`;
    $('deleteModal').classList.add('active');
}

async function handleConfirmDelete() {
    try {
        if (deleteAllFlag) {
            const res = await api('/tasks', 'DELETE');
            tasks = [];
            showToast(res.message, 'danger');
        } else if (deleteTargetId) {
            const res = await api(`/tasks/${deleteTargetId}`, 'DELETE');
            tasks = tasks.filter((task) => task.id !== deleteTargetId);
            showToast(res.message, 'danger');
        }
    } catch (err) {
        showToast(err.message || 'Gagal menghapus!', 'danger');
    }

    closeDeleteModal();
    cancelEdit();
    renderTasks();
}

function closeDeleteModal() {
    $('deleteModal').classList.remove('active');
    deleteTargetId = null;
    deleteAllFlag = false;
}

function init() {
    $('taskForm')?.addEventListener('submit', handleFormSubmit);
    $('btnCancel')?.addEventListener('click', cancelEdit);
    $('btnConfirmDelete')?.addEventListener('click', handleConfirmDelete);
    $('btnCancelDelete')?.addEventListener('click', closeDeleteModal);
    $('btnDeleteAll')?.addEventListener('click', confirmDeleteAll);

    ['searchInput', 'filterPriority', 'filterCategory', 'filterStatus'].forEach((id) => {
        $(id)?.addEventListener('input', renderTasks);
        $(id)?.addEventListener('change', renderTasks);
    });

    renderTasks();
}

window.TaskFlow = {
    toggleComplete,
    togglePin,
    addComment,
    deleteComment,
    editTask,
    confirmDelete,
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
