<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/db.php';

require_login();
$pdo = db();
$error = '';

$vehicles = $pdo->query("SELECT id, plate_no, make, model, daily_rate, status FROM vehicles WHERE status='available' ORDER BY created_at DESC")->fetchAll();

if (is_post()) {
  csrf_verify();

  $vehicle_id = (int)($_POST['vehicle_id'] ?? 0);
  $customer_name = trim((string)($_POST['customer_name'] ?? ''));
  $customer_phone = trim((string)($_POST['customer_phone'] ?? ''));
  $start_date = (string)($_POST['start_date'] ?? '');
  $end_date = (string)($_POST['end_date'] ?? '');

  if ($vehicle_id <= 0 || $customer_name === '' || $customer_phone === '' || $start_date === '' || $end_date === '') {
    $error = 'All fields are required.';
  } elseif (strtotime($end_date) < strtotime($start_date)) {
    $error = 'End date must be on/after start date.';
  } else {
    // Fetch rate (server-side trust)
    $st = $pdo->prepare("SELECT daily_rate, status FROM vehicles WHERE id=? LIMIT 1");
    $st->execute([$vehicle_id]);
    $veh = $st->fetch();

    if (!$veh || $veh['status'] !== 'available') {
      $error = 'Vehicle is not available.';
    } else {
      $days = (int)ceil((strtotime($end_date) - strtotime($start_date)) / 86400) + 1;
      $total = $days * (float)$veh['daily_rate'];

      $pdo->beginTransaction();
      try {
        $ins = $pdo->prepare("INSERT INTO rentals (vehicle_id, customer_name, customer_phone, start_date, end_date, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
        $ins->execute([$vehicle_id, $customer_name, $customer_phone, $start_date, $end_date, $total]);

        $upd = $pdo->prepare("UPDATE vehicles SET status='rented' WHERE id=?");
        $upd->execute([$vehicle_id]);

        $pdo->commit();
        redirect('rentals.php');
      } catch (Throwable $t) {
        $pdo->rollBack();
        $error = 'Could not create rental.';
      }
    }
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>New Rental</h1>
</div>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="card">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>

  <label>Vehicle</label>
  <select name="vehicle_id" required>
    <option value="">Select vehicle</option>
    <?php foreach ($vehicles as $v): ?>
      <option value="<?= (int)$v['id'] ?>">
        <?= e($v['plate_no'].' - '.$v['make'].' '.$v['model'].' (Rate: '.number_format((float)$v['daily_rate'],2).'/day)') ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Customer Name</label>
  <input name="customer_name" required/>

  <label>Customer Phone</label>
  <input name="customer_phone" required/>

  <label>Start Date</label>
  <input name="start_date" type="date" required/>

  <label>End Date</label>
  <input name="end_date" type="date" required/>

  <button type="submit">Create Rental</button>
  <a class="btn secondary" href="rentals.php">Cancel</a>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
