<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_login();
$pdo = db();

$q = trim((string)($_GET['q'] ?? ''));
$params = [];
$sql = "SELECT * FROM vehicles";
if ($q !== '') {
  $sql .= " WHERE plate_no LIKE ? OR make LIKE ? OR model LIKE ?";
  $like = "%{$q}%";
  $params = [$like, $like, $like];
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vehicles = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Vehicles</h1>
</div>

<div class="page-toolbar">
  <form method="get" class="toolbar-search">
    <input name="q" placeholder="Search" value="<?= e($q) ?>"/>
    <button type="submit">Search</button>
  </form>
  <?php if (is_admin()): ?>
    <a class="btn primary" href="vehicle_add.php">+ Add Vehicle</a>
  <?php endif; ?>
</div>

<div class="data-section">
  <div class="card">
    <?php if (empty($vehicles)): ?>
      <div class="empty-state"><p>No vehicles.</p></div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Plate</th>
              <th>Make</th>
              <th>Model</th>
              <th class="num">Year</th>
              <th class="num">Daily Rate</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($vehicles as $v): ?>
              <?php
              $statusClass = $v['status'] === 'available' ? 'success' : ($v['status'] === 'rented' ? 'warning' : 'neutral');
              ?>
              <tr>
                <td><span class="cell-vehicle"><?= e($v['plate_no']) ?></span></td>
                <td><?= e($v['make']) ?></td>
                <td><?= e($v['model']) ?></td>
                <td class="num"><?= e((string)$v['year']) ?></td>
                <td class="num"><?= e(number_format((float)$v['daily_rate'], 2)) ?></td>
                <td><span class="badge <?= e($statusClass) ?>"><?= e($v['status']) ?></span></td>
                <?php if (is_admin()): ?>
                <td>
                  <div class="form-actions form-actions-inline">
                    <a class="btn secondary" href="vehicle_edit.php?id=<?= (int)$v['id'] ?>">Edit</a>
                    <a class="btn danger" href="vehicle_delete.php?id=<?= (int)$v['id'] ?>">Delete</a>
                  </div>
                </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
