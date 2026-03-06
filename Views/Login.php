
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}
require_once __DIR__ . '/../Controller/LoginController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    LoginController::login();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Ingresar — Sistema de Turnos</title>

</head>
<body class="login-page">

<div class="login-box">
    <div class="login-logo">
        <span class="icon">🏥</span>
        <h2>Sistema de Turnos</h2>
        <p>Ingresá con tu cuenta para continuar</p>
    </div>

    <form method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="tu@email.com" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-block" style="margin-top:1rem;">
            Ingresar a tu cuenta
        </button>
    </form>

    <p class="register-link">
        ¿No tenés cuenta? <a href="cliente/Registrar.php">Registrarse</a>
    </p>
</div>

</body>
</html>
