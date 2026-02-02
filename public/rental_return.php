<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/db.php';

require_admin();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
SELECT r.*, v.id AS v_id, v.plate_no, v.make, v.model
FROM rentals r
JOIN vehicles v ON v.id = r.vehicle_id
WHERE r.id = ?
LIMIT 1
");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) { http_response_code(404); exit('Rental not found.'); }
if (!empty($r['returned_at'])) { redirect('rentals.php'); }

if (is_post()) {
  csrf_verify();
  $pdo->beginTransaction();
  try {
    $updR = $pdo->prepare("UPDATE rentals SET returned_at = NOW() WHERE id=?");
    $updR->execute([$id]);

    $updV = $pdo->prepare("UPDATE vehicles SET status='available' WHERE id=?");
    $updV->execute([(int)$r['v_id']]);

    $pdo->commit();
    redirect('rentals.php');
  } catch (Throwable $t) {
    $pdo->rollBack();
    http_response_code(500);
    exit('Failed to mark returned.');
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Mark Returned</h1>
</div>
<div class="card">
  <p><strong>Vehicle:</strong> <?= e($r['plate_no'] . ' — ' . $r['make'] . ' ' . $r['model']) ?></p>
  <p><strong>Customer:</strong> <?= e($r['customer_name']) ?> · <?= e($r['customer_phone']) ?></p>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
    <div class="form-actions">
      <button type="submit" class="primary">Confirm Return</button>
      <a class="btn secondary" href="rentals.php">Cancel</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
