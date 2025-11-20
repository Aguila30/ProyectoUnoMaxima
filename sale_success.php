<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$s = $pdo->prepare("SELECT * FROM sales WHERE id = ?");
$s->execute([$id]);
$sale = $s->fetch();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Venta completada</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<?php if ($sale): ?>
  <h2>Venta registrada (ID <?= $sale['id'] ?>)</h2>
  <p>Total: $<?= number_format($sale['total'],2) ?></p>
  <p>Fecha: <?= $sale['sale_date'] ?></p>
  <a href="checkout.php">Nueva venta</a> | <a href="dashboard.php">Dashboard</a>
<?php else: ?>
  <p>Venta no encontrada.</p>
<?php endif; ?>
</body></html>
