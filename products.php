<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

// LISTAR
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Productos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Productos</h2>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Salir</a>
        </div>
    </div>

    <!-- AGREGAR PRODUCTO -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Agregar producto
        </div>

        <div class="card-body">
            <form action="add_product.php" method="post" class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nombre:</label>
                    <input name="name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Descripción:</label>
                    <input name="description" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Precio:</label>
                    <input name="price" type="number" step="0.01" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Stock:</label>
                    <input name="stock" type="number" class="form-control" required>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100" type="submit">Agregar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTADO -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Listado de productos
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th width="180">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['id']) ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td>$<?= number_format($p['price'],2) ?></td>
                        <td><?= intval($p['stock']) ?></td>
                        <td>

                            <!-- BOTÓN EDITAR -->
                            <button class="btn btn-warning btn-sm editBtn"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="<?= $p['id'] ?>"
                                data-name="<?= htmlspecialchars($p['name'], ENT_QUOTES) ?>"
                                data-description="<?= htmlspecialchars($p['description'] ?? '', ENT_QUOTES) ?>"
                                data-price="<?= $p['price'] ?>"
                                data-stock="<?= $p['stock'] ?>">
                                Editar
                            </button>

                            <!-- BOTÓN ELIMINAR -->
                            <a 
                                href="delete_product.php?id=<?= $p['id'] ?>" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar este producto?');">
                                Eliminar
                            </a>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL BOOTSTRAP -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form action="update_product.php" method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Editar producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <input type="hidden" name="id" id="edit_id">

            <div class="mb-3">
                <label class="form-label">Nombre:</label>
                <input name="name" id="edit_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción:</label>
                <input name="description" id="edit_description" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Precio:</label>
                <input name="price" id="edit_price" type="number" step="0.01" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock:</label>
                <input name="stock" id="edit_stock" type="number" class="form-control" required>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>

      </form>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Script para llenar el modal con los datos
document.querySelectorAll(".editBtn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.getElementById("edit_id").value = btn.dataset.id;
        document.getElementById("edit_name").value = btn.dataset.name;
        document.getElementById("edit_description").value = btn.dataset.description;
        document.getElementById("edit_price").value = btn.dataset.price;
        document.getElementById("edit_stock").value = btn.dataset.stock;
    });
});
</script>

</body>
</html>
