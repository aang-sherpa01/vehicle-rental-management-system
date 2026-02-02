<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_login();
header('Content-Type: application/json; charset=utf-8');

$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));

if ($q === '' || mb_strlen($q) < 2) {
  echo json_encode([]);
  exit;
}

$like = "%{$q}%";
$stmt = $pdo->prepare("
  SELECT plate_no, make, model
  FROM vehicles
  WHERE plate_no LIKE ? OR make LIKE ? OR model LIKE ?
  ORDER BY created_at DESC
  LIMIT 8
");
$stmt->execute([$like, $like, $like]);

echo json_encode($stmt->fetchAll());
