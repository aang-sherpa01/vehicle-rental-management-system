<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!empty($_SESSION['user'])) {
  redirect('index.php');
}
$error = '';

if (is_post()) {
  csrf_verify();
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');
  $confirm = (string)($_POST['confirm_password'] ?? '');

  if ($username === '' || $password === '' || $confirm === '') {
    $error = 'All fields are required.';
  } elseif (strlen($username) < 3) {
    $error = 'Username must be at least 3 characters.';
  } elseif (strlen($password) < 6) {
    $error = 'Password must be at least 6 characters.';
  } elseif ($password !== $confirm) {
    $error = 'Passwords do not match.';
  } else {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
      $error = 'Username already taken.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $role = 'customer';
      $ins = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
      $ins->execute([$username, $hash, $role]);
      redirect('login.php');
    }
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="center-page">
  <div class="card login-card">
    <h1>Sign up</h1>

    <?php if ($error): ?>
      <div class="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <label>Username</label>
      <input name="username" value="<?= e((string)($_POST['username'] ?? '')) ?>" required minlength="3">

      <label>Password</label>
      <input name="password" type="password" required minlength="6">

      <label>Confirm password</label>
      <input name="confirm_password" type="password" required minlength="6">

      <div class="form-actions">
        <button type="submit" class="primary">Sign up</button>
      </div>
    </form>
    <p class="muted" style="margin-top: 16px;"><a href="login.php">Already have an account? Log in</a></p>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
