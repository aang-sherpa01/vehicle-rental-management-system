<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_login();
$pdo = db();

$available = (int)$pdo->query("SELECT COUNT(*) AS c FROM vehicles WHERE status='available'")->fetch()['c'];
$rented = (int)$pdo->query("SELECT COUNT(*) AS c FROM vehicles WHERE status='rented'")->fetch()['c'];
$activeRentals = (int)$pdo->query("SELECT COUNT(*) AS c FROM rentals WHERE returned_at IS NULL")->fetch()['c'];

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Dashboard</h1>
</div>

<div class="grid">
  <div class="kpi-card accent-primary">
    <div class="kpi-label">Available vehicles</div>
    <div class="kpi"><?= $available ?></div>
  </div>
  <div class="kpi-card accent-warning">
    <div class="kpi-label">Currently rented</div>
    <div class="kpi"><?= $rented ?></div>
  </div>
  <div class="kpi-card accent-success">
    <div class="kpi-label">Open rentals</div>
    <div class="kpi"><?= $activeRentals ?></div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
