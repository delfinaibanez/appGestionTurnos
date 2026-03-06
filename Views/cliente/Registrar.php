<?php
require_once __DIR__ . '/../../Config/Auth.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Registrarse</title>
</head>
<body class="login-page">

<?php
$mensaje = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../Controller/ClienteController.php';
    $res = ClienteController::registrarCliente($_POST);

    if (isset($res['ok']) && $res['ok']) {
        header("Location: ../../Login.php");
        exit;
    } else {
        $error = $res['mensaje'] ?? 'Error al registrar. Intentá de nuevo.';
    }
}
?>

<div class="login-box" style="max-width:480px;">
    <div class="login-logo">
        <span class="icon">🏥</span>
        <h2>Crear cuenta</h2>
        <p>Ingresá tus datos para registrarte como cliente</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
        </div>

        <div class="form-group">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" placeholder="Tu apellido" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" placeholder="Ej: 2614000000" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="tu@email.com" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-block" style="margin-top:1rem;">Registrarse</button>
    </form>

    <p class="register-link">
        ¿Ya tenés cuenta? <a href="../../Login.php">Ingresar</a>
    </p>
</div>

</body>
</html>