<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

// cargar productos para mostrar select
$prodStmt = $pdo->query("SELECT id, name, price, stock FROM products ORDER BY name");
$products = $prodStmt->fetchAll();

// Manejo de venta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Esperamos un arreglo 'items' con keys product_id y quantity (por ejemplo desde inputs repetidos)
    $items = $_POST['items'] ?? [];
    if (empty($items)) {
        flash('No hay artículos en la venta.');
        header('Location: checkout.php'); exit;
    }

    // validar y calcular total
    $total = 0;
    $validItems = [];
    foreach ($items as $it) {
        $pid = intval($it['product_id']);
        $qty = intval($it['quantity']);
        if ($qty <= 0) continue;

        $stmt = $pdo->prepare("SELECT id, price, stock FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $p = $stmt->fetch();
        if (!$p) continue;
        if ($qty > $p['stock']) {
            flash("Stock insuficiente para el producto ID $pid.");
            header('Location: checkout.php'); exit;
        }
        $subtotal = $p['price'] * $qty;
        $total += $subtotal;
        $validItems[] = [
            'product_id' => $pid,
            'quantity' => $qty,
            'unit_price' => $p['price'],
            'subtotal' => $subtotal
        ];
    }

    if (empty($validItems)) {
        flash('No hay artículos válidos.');
        header('Location: checkout.php'); exit;
    }

    // Insertar venta (usar transacción)
    try {
        $pdo->beginTransaction();
        $stmtSale = $pdo->prepare("INSERT INTO sales (user_id, total) VALUES (?, ?)");
        $stmtSale->execute([$_SESSION['user_id'], $total]);
        $saleId = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($validItems as $vi) {
            $stmtItem->execute([$saleId, $vi['product_id'], $vi['quantity'], $vi['unit_price'], $vi['subtotal']]);
            $stmtUpdateStock->execute([$vi['quantity'], $vi['product_id']]);
        }

        $pdo->commit();
        header("Location: sale_success.php?id=$saleId");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('Error registrando la venta.');
        header('Location: checkout.php'); exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Checkout</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Nuevo cobro</h2>
<?php if($m = get_flash()) echo "<p>$m</p>"; ?>
<form method="post">
  <div id="items">
    <div class="item">
      Producto:
      <select name="items[0][product_id]">
        <?php foreach($products as $p): ?>
          <option value="<?= $p['id'] ?>"><?=htmlspecialchars($p['name'])?> (Stock: <?= $p['stock'] ?>) - $<?= number_format($p['price'],2) ?></option>
        <?php endforeach; ?>
      </select>
      Cantidad: <input name="items[0][quantity]" type="number" value="1" min="1">
    </div>
  </div>
  <button type="button" onclick="addItem()">Agregar artículo</button>
  <br><br>
  <button>Realizar venta</button>
</form>

<script>
let idx = 1;
function addItem(){
  const container = document.getElementById('items');
  const div = document.createElement('div');
  div.className = 'item';
  div.innerHTML = `Producto:
  <select name="items[${idx}][product_id]">
    <?php foreach($products as $p): ?>
      <option value="<?= $p['id'] ?>"><?=htmlspecialchars($p['name'])?> (Stock: <?= $p['stock'] ?>) - $<?= number_format($p['price'],2) ?></option>
    <?php endforeach; ?>
  </select>
  Cantidad: <input name="items[${idx}][quantity]" type="number" value="1" min="1">
  <button type="button" onclick="this.parentNode.remove()">Eliminar</button>`;
  container.appendChild(div);
  idx++;
}
</script>
</body></html>
