<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

require_login();
$pdo = db();

$stmt = $pdo->query("
  SELECT r.id, r.vehicle_id, r.customer_name, r.customer_phone,
         r.start_date, r.end_date, r.returned_at, r.total_amount, r.created_at,
         v.plate_no, v.make, v.model
  FROM rentals r
  JOIN vehicles v ON v.id = r.vehicle_id
  ORDER BY r.created_at DESC
");
$rentals = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Rentals</h1>
</div>

<div class="page-toolbar">
  <a class="btn primary" href="rental_add.php">+ New Rental</a>
</div>

<div class="data-section">
  <div class="card">
    <?php if (empty($rentals)): ?>
      <div class="empty-state"><p>No rentals.</p></div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Vehicle</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Start</th>
              <th>End</th>
              <th class="num">Total</th>
              <th>Status</th>
              <?php if (is_admin()): ?><th>Actions</th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rentals as $r): ?>
              <tr>
                <td><span class="cell-vehicle"><?= e($r['plate_no'] . ' — ' . $r['make'] . ' ' . $r['model']) ?></span></td>
                <td><?= e($r['customer_name']) ?></td>
                <td class="cell-muted"><?= e($r['customer_phone']) ?></td>
                <td><?= e($r['start_date']) ?></td>
                <td><?= e($r['end_date']) ?></td>
                <td class="num"><?= e(number_format((float)$r['total_amount'], 2)) ?></td>
                <td>
                  <?php if (!empty($r['returned_at'])): ?>
                    <span class="badge success">Returned</span>
                  <?php else: ?>
                    <span class="badge warning">Active</span>
                  <?php endif; ?>
                </td>
                <?php if (is_admin()): ?>
                <td>
                  <div class="form-actions form-actions-inline">
                    <?php if (empty($r['returned_at'])): ?>
                      <a class="btn primary" href="rental_return.php?id=<?= (int)$r['id'] ?>">Mark Returned</a>
                    <?php else: ?>
                      <span class="cell-muted">—</span>
                    <?php endif; ?>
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
