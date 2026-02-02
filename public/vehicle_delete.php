<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/db.php';

require_admin();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id=?");
$stmt->execute([$id]);
$v = $stmt->fetch();
if (!$v) { http_response_code(404); exit('Vehicle not found.'); }

$error = '';
if (is_post()) {
  csrf_verify();
  try {
    $del = $pdo->prepare("DELETE FROM vehicles WHERE id=?");
    $del->execute([$id]);
    redirect('vehicles.php');
  } catch (PDOException $e) {
    $error = 'Cannot delete vehicle (it may have rentals).';
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Delete Vehicle</h1>
</div>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<div class="card">
  <p>Are you sure you want to delete <strong><?= e($v['plate_no']) ?></strong> (<?= e($v['make'].' '.$v['model']) ?>)?</p>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
    <button class="danger" type="submit">Yes, Delete</button>
    <a class="btn secondary" href="vehicles.php">Cancel</a>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
