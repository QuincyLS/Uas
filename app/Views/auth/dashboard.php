<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - To-Do List</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="wrap">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <button id="logoutBtn" class="btn btn-ghost">Logout</button>
    </div>

    <div id="msg" class="msg"></div>

    <div class="card">
        <form id="todoForm">
            <input type="hidden" id="todoId" value="">
            <label>Judul tugas</label>
            <input type="text" id="title" required>
            <label>Catatan (opsional)</label>
            <textarea id="description"></textarea>
            <button type="submit" id="submitBtn" class="btn btn-pine">Tambah Tugas</button>
            <button type="button" id="cancelEditBtn" class="btn btn-ghost" style="display:none">Batal</button>
        </form>
    </div>
    <div class="card" style="display:flex; gap:12px; align-items:end;">
        <div style="flex:1; margin-bottom:0">
            <label>Cari tugas</label>
            <input type="text" id="searchInput" placeholder="Ketik judul tugas..." style="margin-bottom:0">
        </div>
        <div>
            <label>Status</label>
            <select id="statusFilter" style="padding:10px; border:1px solid #e4dcc6; border-radius:6px;">
                <option value="">Semua</option>
                <option value="pending">Belum selesai</option>
                <option value="done">Selesai</option>
            </select>
        </div>
    </div>
    <ul id="todoList" class="list"></ul>
    <p id="emptyState" class="empty" style="display:none">Belum ada tugas.</p>
</div>

<script>
const API_BASE   = '<?= base_url('api') ?>';
const form       = document.getElementById('todoForm');
const todoIdInput= document.getElementById('todoId');
const titleInput = document.getElementById('title');
const descInput  = document.getElementById('description');
const submitBtn  = document.getElementById('submitBtn');
const cancelBtn  = document.getElementById('cancelEditBtn');
const listEl     = document.getElementById('todoList');
const emptyState = document.getElementById('emptyState');
const msg        = document.getElementById('msg');

function showMsg(text, type) {
    msg.textContent = text;
    msg.className = 'msg show ' + type;
    setTimeout(() => msg.className = 'msg', 2000);
}

async function loadTodos() {
    const keyword = document.getElementById('searchInput').value;
    const status  = document.getElementById('statusFilter').value;

    const params = new URLSearchParams();
    if (keyword) params.set('q', keyword);
    if (status) params.set('status', status);

    const res = await fetch(`${API_BASE}/todos?${params.toString()}`, { credentials: 'include' });
    if (res.status === 401) { window.location.href = '<?= base_url('login') ?>'; return; }
    const data = await res.json();
    renderTodos(data.data || []);
}

function renderTodos(todos) {
    listEl.innerHTML = '';
    emptyState.style.display = todos.length ? 'none' : 'block';

    todos.forEach((todo) => {
        const li = document.createElement('li');
        li.className = 'item';
        li.innerHTML = `
            <button class="check ${todo.is_done == 1 ? 'done' : ''}" data-action="toggle" data-id="${todo.id}">${todo.is_done == 1 ? '✓' : ''}</button>
            <div style="flex:1">
                <p class="item-title ${todo.is_done == 1 ? 'done' : ''}">${todo.title}</p>
                ${todo.description ? `<p>${todo.description}</p>` : ''}
            </div>
            <div class="item-actions">
                <button data-action="edit" data-id="${todo.id}" data-title="${todo.title}" data-desc="${todo.description || ''}">Edit</button>
                <button data-action="delete" data-id="${todo.id}" class="danger">Hapus</button>
            </div>`;
        listEl.appendChild(li);
    });
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = todoIdInput.value;
    const payload = { title: titleInput.value, description: descInput.value };
    const url = id ? `${API_BASE}/todos/${id}` : `${API_BASE}/todos`;
    const method = id ? 'PUT' : 'POST';

    const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify(payload),
    });
    const data = await res.json();

    if (!res.ok) { showMsg(data.message || 'Gagal.', 'error'); return; }

    showMsg(id ? 'Tugas diperbarui.' : 'Tugas ditambahkan.', 'success');
    resetForm();
    loadTodos();
});

listEl.addEventListener('click', async (e) => {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const { action, id } = btn.dataset;

    if (action === 'toggle') {
        await fetch(`${API_BASE}/todos/${id}/toggle`, { method: 'PATCH', credentials: 'include' });
        loadTodos();
    }
    if (action === 'edit') {
        todoIdInput.value = id;
        titleInput.value = btn.dataset.title;
        descInput.value = btn.dataset.desc;
        submitBtn.textContent = 'Simpan Perubahan';
        cancelBtn.style.display = 'inline-block';
    }
    if (action === 'delete') {
        if (!confirm('Hapus tugas ini?')) return;
        await fetch(`${API_BASE}/todos/${id}`, { method: 'DELETE', credentials: 'include' });
        loadTodos();
    }
});

cancelBtn.addEventListener('click', resetForm);
function resetForm() {
    todoIdInput.value = '';
    form.reset();
    submitBtn.textContent = 'Tambah Tugas';
    cancelBtn.style.display = 'none';
}

document.getElementById('logoutBtn').addEventListener('click', async () => {
    await fetch(`${API_BASE}/logout`, { method: 'POST', credentials: 'include' });
    window.location.href = '<?= base_url('login') ?>';
});

document.getElementById('searchInput').addEventListener('input', loadTodos);
document.getElementById('statusFilter').addEventListener('change', loadTodos);

loadTodos();
</script>
</body>
</html>