<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_guest();

$error = '';
$flash = flash_message();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Enter your username or email and password.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id, full_name, username, email, password_hash FROM users WHERE username = :username OR email = :email LIMIT 1');
            $stmt->execute([
                'username' => $login,
                'email' => $login,
            ]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'full_name' => $user['full_name'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                ];
                redirect_with_message('index.php', 'Welcome back, ' . $user['username'] . '.');
            }

            $error = 'The login details do not match any account.';
        } catch (PDOException $exception) {
            $error = 'Could not check your login. Make sure MySQL is running and database.sql has been imported.';
        } catch (Throwable $exception) {
            $error = 'Login failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | G&F Box</title>
    <link rel="stylesheet" href="app.css">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <a class="auth-brand" href="index.php">G&F Box</a>
        <form class="auth-card" method="post" action="login.php">
            <h1>Login</h1>
            <?php if ($flash): ?><p class="alert success"><?= htmlspecialchars($flash) ?></p><?php endif; ?>
            <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

            <label for="login">Username or email</label>
            <input id="login" name="login" type="text" required autocomplete="username">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">

            <button type="submit">Login</button>
            <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
        </form>
    </main>
</body>
</html>
