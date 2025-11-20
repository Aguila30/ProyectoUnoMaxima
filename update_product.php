<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['id'])) {
        flash('ID de producto no recibido.');
        header('Location: products.php'); exit;
    }

    $id    = intval($_POST['id']);
    $name  = trim($_POST['name']);
    $desc  = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
    $stmt->execute([$name, $desc, $price, $stock, $id]);

     echo "Funciono";

    flash('Producto actualizado.');
    header('Location: products.php'); exit;
}

header('Location: products.php');
