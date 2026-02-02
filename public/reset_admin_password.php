<?php
/**
 * One-time script: resets admin password to Admin@123.
 * Run once in browser (e.g. .../public/reset_admin_password.php), then DELETE this file.
 */
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

$pdo = db();
$hash = password_hash('Admin@123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = 'admin'");
$stmt->execute([$hash]);
$updated = $stmt->rowCount();

header('Content-Type: text/html; charset=utf-8');
echo $updated ? '<p>Admin password has been reset to <strong>Admin@123</strong>. Delete this file (reset_admin_password.php) and <a href="login.php">log in</a>.</p>' : '<p>No admin user found. Run sql/schema_and_speed.sql first.</p>';
