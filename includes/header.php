<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= e(APP_NAME) ?></title>

  <!-- Correct paths -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=1">
</head>
<body>
<header class="topbar">
  <div class="container">
    <div class="brand"><?= e(APP_NAME) ?></div>
    <nav class="nav">
      <?php if (!empty($_SESSION['user'])): ?>
        <a href="index.php">Dashboard</a>
        <a href="vehicles.php">Vehicles</a>
        <a href="rentals.php">Rentals</a>
        <a href="search.php">Search</a>
        <?php if (function_exists('is_admin') && is_admin()): ?>
          <a href="vehicle_add.php">Add Vehicle</a>
        <?php endif; ?>
        <a href="logout.php">Logout (<?= e($_SESSION['user']['username']) ?>)</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Sign up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
