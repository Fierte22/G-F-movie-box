<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_guest();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $username === '' || $email === '' || $password === '') {
        $error = 'Fill in every field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $error = 'Username must be 3-50 characters and use only letters, numbers, or underscores.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $stmt = db()->prepare(
                'INSERT INTO users (full_name, username, email, password_hash) VALUES (:full_name, :username, :email, :password_hash)'
            );
            $stmt->execute([
                'full_name' => $fullName,
                'username' => $username,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            redirect_with_message('login.php', 'Account created. You can login now.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'That username or email is already registered.';
            } else {
                $error = 'Registration failed. Check that MySQL is running and database.sql has been imported.';
            }
        } catch (Throwable $exception) {
            $error = 'Registration failed. Check that MySQL is running and database.sql has been imported.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | G&F Box</title>
    <link rel="stylesheet" href="app.css">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <a class="auth-brand" href="index.php">G&F Box</a>
        <form class="auth-card" method="post" action="register.php">
            <h1>Create account</h1>
            <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" type="text" required autocomplete="name">

            <label for="username">Username</label>
            <input id="username" name="username" type="text" required autocomplete="username">

            <label for="email">Email</label>
            <input id="email" name="email" type="email" required autocomplete="email">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">

            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" name="confirm_password" type="password" required minlength="8" autocomplete="new-password">

            <button type="submit">Create account</button>
            <p class="auth-switch">Already registered? <a href="login.php">Login</a></p>
        </form>
    </main>
</body>
</html>
