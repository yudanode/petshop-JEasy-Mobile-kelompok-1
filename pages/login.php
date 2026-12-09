<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#245c4a">
    <title>Masuk | Pet Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="login-page">
    <main class="login-card">
        <p class="login-eyebrow">APLIKASI TOKO HEWAN</p>
        <h1>Pet Shop</h1>
        <p class="login-intro">Masuk dengan akun yang diberikan oleh admin.</p>

        <form id="loginForm">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="50"
                autocomplete="username" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                autocomplete="current-password" required>

            <button type="submit" id="loginButton">Masuk</button>
            <p id="loginMessage" class="login-message" role="status" aria-live="polite"></p>
        </form>
    </main>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            const button = document.getElementById('loginButton');
            const message = document.getElementById('loginMessage');
            button.disabled = true;
            message.textContent = 'Memeriksa akun...';
            message.classList.remove('error');

            try {
                const response = await fetch('api/auth/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        username: document.getElementById('username').value,
                        password: document.getElementById('password').value
                    })
                });
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Login gagal.');
                }

                window.location.replace('index.php');
            } catch (error) {
                message.textContent = error.message || 'Tidak dapat menghubungi server.';
                message.classList.add('error');
                button.disabled = false;
            }
        });
    </script>
</body>
</html>
