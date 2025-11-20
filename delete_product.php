<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

if (!isset($_GET['id'])) {
    flash("ID de producto no recibido.");
    header('Location: products.php'); exit;
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

flash('Producto eliminado.');
header('Location: products.php');
exit;
