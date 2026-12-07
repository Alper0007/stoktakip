<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_login(): void { if (!is_logged_in()) { header('Location: login.php'); exit; } }
function login(string $username,string $password): bool {
    if (!file_exists(USERS_FILE)) return false;
    $users=json_decode(file_get_contents(USERS_FILE),true);
    if (!is_array($users)) return false;
    foreach ($users as $u) {
        if ($u['username']===$username && password_verify($password,$u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']=$u['id']; $_SESSION['username']=$u['username'];
            return true;
        }
    }
    return false;
}
function logout(): void { $_SESSION=[]; session_destroy(); }
