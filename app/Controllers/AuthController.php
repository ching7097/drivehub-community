<?php

declare(strict_types=1);

final class AuthController
{
    public static function handleRegister(): void
    {
        verify_csrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $pass = (string) ($_POST['password'] ?? '');
        $pass2 = (string) ($_POST['password_confirm'] ?? '');
        $nick = trim((string) ($_POST['nickname'] ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Invalid email.');
            redirect(BASE_URL . '/register.php');
        }
        if (strlen($pass) < 8) {
            flash_set('error', 'Password must be at least 8 characters.');
            redirect(BASE_URL . '/register.php');
        }
        if ($pass !== $pass2) {
            flash_set('error', 'Passwords do not match.');
            redirect(BASE_URL . '/register.php');
        }
        if (strlen($nick) < 2 || strlen($nick) > 64) {
            flash_set('error', 'Nickname must be 2–64 characters.');
            redirect(BASE_URL . '/register.php');
        }
        if (User::findByEmail($email)) {
            flash_set('error', 'Email already registered.');
            redirect(BASE_URL . '/register.php');
        }
        if (User::findByNickname($nick)) {
            flash_set('error', 'Nickname taken.');
            redirect(BASE_URL . '/register.php');
        }

        $id = User::create($email, $pass, $nick);
        $_SESSION['user_id'] = $id;
        flash_set('success', 'Welcome to ' . APP_NAME . '.');
        redirect(BASE_URL . '/index.php');
    }

    public static function handleLogin(): void
    {
        verify_csrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $pass = (string) ($_POST['password'] ?? '');
        $user = User::findByEmail($email);
        if (!$user || !User::verifyPassword($user, $pass)) {
            flash_set('error', 'Invalid credentials.');
            redirect(BASE_URL . '/login.php');
        }
        if (User::isBanned($user)) {
            flash_set('error', 'Account restricted. Contact support.');
            redirect(BASE_URL . '/login.php');
        }
        $_SESSION['user_id'] = (int) $user['id'];
        flash_set('success', 'Signed in.');
        redirect(BASE_URL . '/index.php');
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
        }
        session_destroy();
        redirect(BASE_URL . '/index.php');
    }
}
