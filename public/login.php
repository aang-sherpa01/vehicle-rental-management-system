<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!empty($_SESSION['user'])) {
  redirect('index.php');
}
$error = '';

if (is_post()) {
  csrf_verify();
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');

  if ($username === '' || $password === '') {
    $error = 'Username and password are required.';
  } elseif (!attempt_login($username, $password)) {
    $error = 'Invalid credentials.';
  } else {
    redirect('index.php');
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="center-page">
  <div class="card login-card">
    <h1>Login</h1>

    <?php if ($error): ?>
      <div class="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <label>Username</label>
      <input name="username" required>

      <label>Password</label>
      <input name="password" type="password" required>

      <div class="form-actions">
        <button class="primary">Sign in</button>
      </div>
    </form>
    <p class="muted" style="margin-top: 16px;"><a href="register.php">Create an account</a></p>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>



