<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/db.php';

require_admin();
$pdo = db();
$error = '';

if (is_post()) {
  csrf_verify();

  $plate = strtoupper(trim((string)($_POST['plate_no'] ?? '')));
  $make  = trim((string)($_POST['make'] ?? ''));
  $model = trim((string)($_POST['model'] ?? ''));
  $year  = (int)($_POST['year'] ?? 0);
  $rate  = (float)($_POST['daily_rate'] ?? 0);
  $status = (string)($_POST['status'] ?? 'available');

  if ($plate === '' || $make === '' || $model === '' || $year < 1980 || $year > (int)date('Y') + 1 || $rate <= 0) {
    $error = 'Please provide valid vehicle data.';
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO vehicles (plate_no, make, model, year, daily_rate, status) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([$plate, $make, $model, $year, $rate, $status]);
      redirect('vehicles.php');
    } catch (PDOException $e) {
      $error = 'Plate number already exists or database error.';
    }
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1>Add Vehicle</h1>
</div>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="card">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>

  <label>Plate No</label>
  <input name="plate_no" value="<?= e((string)($_POST['plate_no'] ?? '')) ?>" required/>

  <label>Make</label>
  <input name="make" value="<?= e((string)($_POST['make'] ?? '')) ?>" required/>

  <label>Model</label>
  <input name="model" value="<?= e((string)($_POST['model'] ?? '')) ?>" required/>

  <label>Year</label>
  <input name="year" type="number" value="<?= e((string)($_POST['year'] ?? (string)date('Y'))) ?>" required/>

  <label>Daily Rate</label>
  <input name="daily_rate" type="number" step="0.01" value="<?= e((string)($_POST['daily_rate'] ?? '')) ?>" required/>

  <label>Status</label>
  <select name="status">
    <?php foreach (['available','rented','maintenance'] as $s): ?>
      <option value="<?= e($s) ?>" <?= (($s === ($_POST['status'] ?? 'available')) ? 'selected' : '') ?>><?= e($s) ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Save</button>
  <a class="btn secondary" href="vehicles.php">Cancel</a>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
