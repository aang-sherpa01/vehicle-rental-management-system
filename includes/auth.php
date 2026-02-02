<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

function require_login(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
  }
}

function is_admin(): bool {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  return !empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}

function require_admin(): void {
  require_login();
  if (!is_admin()) {
    http_response_code(403);
    exit('Access denied. Admin only.');
  }
}

function attempt_login(string $username, string $password): bool {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  $pdo = db();

  $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if (!$user) return false;

  $stored = $user['password_hash'];
  if (!password_verify($password, $stored)) {
    // One-time fix: SQL seed hash may be invalid; replace with correct hash when user enters Admin@123
    $brokenSeedHash = '$2y$10$QJmVj7N6oEJ9p9G6dMZpD.5dV3ZQq7Q5v3H4yPZbS4mB.4y7K9p3i';
    if ($user['username'] === 'admin' && $stored === $brokenSeedHash && $password === 'Admin@123') {
      $newHash = password_hash('Admin@123', PASSWORD_DEFAULT);
      $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
      $upd->execute([$newHash, $user['id']]);
    } else {
      return false;
    }
  }

  session_regenerate_id(true);
  $_SESSION['user'] = [
    'id' => (int)$user['id'],
    'username' => $user['username'],
    'role' => $user['role'],
  ];
  return true;
}

function logout(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
  }
  session_destroy();
}
