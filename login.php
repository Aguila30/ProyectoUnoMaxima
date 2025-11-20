<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // iniciar sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        flash('Bienvenido '.$user['username']);
        header('Location: dashboard.php'); exit;
    } else {
        flash('Usuario o contraseña incorrectos.');
        header('Location: login.php'); exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Iniciar sesión</h2>
<?php if($m = get_flash()) echo "<p>$m</p>"; ?>
<form method="post">
  Usuario: <input name="username"><br>
  Contraseña: <input type="password" name="password"><br>
  <button>Entrar</button>
</form>
<a href="register.php">Crear cuenta</a>
</body></html>
