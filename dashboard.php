<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

// Ingresos del día (hoy)
$stmt = $pdo->prepare("SELECT IFNULL(SUM(total),0) as total FROM sales WHERE DATE(sale_date) = CURDATE()");
$stmt->execute();
$daily = $stmt->fetchColumn();

// Ingresos de esta semana (ISO week) - usar YEARWEEK con modo 1
$stmt = $pdo->prepare("SELECT IFNULL(SUM(total),0) as total FROM sales WHERE YEARWEEK(sale_date,1) = YEARWEEK(CURDATE(),1)");
$stmt->execute();
$weekly = $stmt->fetchColumn();

// Ingresos de este mes
$stmt = $pdo->prepare("SELECT IFNULL(SUM(total),0) as total FROM sales WHERE YEAR(sale_date) = YEAR(CURDATE()) AND MONTH(sale_date) = MONTH(CURDATE())");
$stmt->execute();
$monthly = $stmt->fetchColumn();

// Lista de ventas recientes
$recent = $pdo->query("SELECT s.*, u.username FROM sales s JOIN users u ON u.id = s.user_id ORDER BY s.sale_date DESC LIMIT 20")->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Dashboard</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Dashboard</h2>
<p>Usuario: <?=htmlspecialchars($_SESSION['username'])?> | <a href="products.php">Productos</a> | <a href="checkout.php">Cobrar</a> | <a href="logout.php">Salir</a></p>

<h3>Ingresos</h3>
<ul>
  <li>Hoy (<?=date('Y-m-d')?>): $<?=number_format($daily,2)?></li>
  <li>Esta semana: $<?=number_format($weekly,2)?></li>
  <li>Este mes: $<?=number_format($monthly,2)?></li>
</ul>

<h3>Ventas recientes</h3>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Total</th><th>Usuario</th><th>Fecha</th></tr>
  <?php foreach($recent as $r): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><?= number_format($r['total'],2) ?></td>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td><?= $r['sale_date'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</body></html>
