<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - To-Do List</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="auth-wrap">
    <h1>Daftar Akun</h1>
    <div id="msg" class="msg"></div>
    <div class="card">
        <form id="registerForm">
            <label>Nama</label>
            <input type="text" id="name" required>
            <label>Email</label>
            <input type="email" id="email" required>
            <label>Password</label>
            <input type="password" id="password" minlength="6" required>
            <button type="submit" class="btn btn-pine btn-block">Daftar</button>
        </form>
    </div>
    <p>Sudah punya akun? <a href="<?= base_url('login') ?>">Login</a></p>
</div>

<script>
const form = document.getElementById('registerForm');
const msg  = document.getElementById('msg');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const res = await fetch('<?= base_url('api/register') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
        }),
    });

    const data = await res.json();

    if (!res.ok) {
        const firstError = data.errors ? Object.values(data.errors)[0] : (data.message || 'Registrasi gagal.');
        msg.textContent = firstError;
        msg.className = 'msg show error';
        return;
    }

    msg.textContent = 'Registrasi berhasil! Mengarahkan ke login...';
    msg.className = 'msg show success';
    setTimeout(() => window.location.href = '<?= base_url('login') ?>', 800);
});
</script>
</body>
</html>