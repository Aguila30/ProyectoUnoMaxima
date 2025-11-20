<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        flash('Usuario y contraseña requeridos.');
        header('Location: register.php'); exit;
    }

    // Verificar si ya existe
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        flash('El nombre de usuario ya existe.');
        header('Location: register.php'); exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, fullname) VALUES (?, ?, ?)");
    $stmt->execute([$username, $hash, $fullname]);

    flash('Usuario creado. Ahora inicia sesión.');
    header('Location: login.php'); exit;
}
?>
<!-- HTML simple -->
<!doctype html>
<html><head><meta charset="utf-8"><title>Registro</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Registro</h2>
<?php if($m = get_flash()) echo "<p>$m</p>"; ?>
<form method="post">
  Usuario: <input name="username"><br>
  Nombre completo: <input name="fullname"><br>
  Contraseña: <input type="password" name="password"><br>
  <button>Registrar</button>
</form>
<a href="login.php">Ya tengo cuenta</a>
</body></html>
