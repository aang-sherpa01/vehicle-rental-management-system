<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_login();
$pdo = db();

$q = trim((string)($_GET['q'] ?? ''));
$status = (string)($_GET['status'] ?? '');
$minRate = (string)($_GET['minRate'] ?? '');
$maxRate = (string)($_GET['maxRate'] ?? '');

$where = [];
$params = [];

if ($q !== '') {
  $where[] = "(plate_no LIKE ? OR make LIKE ? OR model LIKE ?)";
  $like = "%{$q}%";
  $params[] = $like; $params[] = $like; $params[] = $like;
}
if (in_array($status, ['available','rented','maintenance'], true)) {
  $where[] = "status = ?";
  $params[] = $status;
}
if ($minRate !== '' && is_numeric($minRate)) {
  $where[] = "daily_rate >= ?";
  $params[] = (float)$minRate;
}
if ($maxRate !== '' && is_numeric($maxRate)) {
  $where[] = "daily_rate <= ?";
  $params[] = (float)$maxRate;
}

$sql = "SELECT * FROM vehicles";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Search Vehicles</h1>
</div>

<form method="get" class="card">
  <label>Keyword</label>
  <input id="vehicleSearch" name="q" value="<?= e($q) ?>" placeholder="Plate, make, model" autocomplete="off"/>
  <div id="suggestions" class="suggestions"></div>

  <div class="grid2">
    <div>
      <label>Status</label>
      <select name="status">
        <option value="">Any</option>
        <?php foreach (['available','rented','maintenance'] as $s): ?>
          <option value="<?= e($s) ?>" <?= ($s === $status ? 'selected' : '') ?>><?= e($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label>Rate range</label>
      <div class="row">
        <input name="minRate" placeholder="Min" value="<?= e($minRate) ?>"/>
        <input name="maxRate" placeholder="Max" value="<?= e($maxRate) ?>"/>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="primary">Search</button>
  </div>
</form>

<div class="data-section" style="margin-top: 24px;">
  <div class="card">
    <?php if (empty($rows)): ?>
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
              <th class="num">Rate</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $v): ?>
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
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
