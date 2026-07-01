<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - To-Do List</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="auth-wrap">
    <h1>Masuk</h1>
    <div id="msg" class="msg"></div>
    <div class="card">
        <form id="loginForm">
            <label>Email</label>
            <input type="email" id="email" required>
            <label>Password</label>
            <input type="password" id="password" required>
            <button type="submit" class="btn btn-pine btn-block">Login</button>
        </form>
    </div>
    <p>Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
</div>

<script>
const form = document.getElementById('loginForm');
const msg  = document.getElementById('msg');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const res = await fetch('<?= base_url('api/login') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
        }),
    });

    const data = await res.json();

    if (!res.ok) {
        msg.textContent = data.message || 'Login gagal.';
        msg.className = 'msg show error';
        return;
    }

    window.location.href = '<?= base_url('dashboard') ?>';
});
</script>
</body>
</html>