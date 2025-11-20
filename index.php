<?php
require 'config.php';

// Si el usuario ya inició sesión, mandarlo al dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Si NO está logueado, mandarlo al login
header('Location: login.php');
exit;
