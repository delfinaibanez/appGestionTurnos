<!--formulario de registro para usuarios adminsitradores en la base de datos -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
        <link rel="stylesheet" href="/css/estilos.css">
    <title>Registrar Administrador</title>
</head>
<body>

<h2>Registrar Administrador</h2>

<form method="POST">
    <input type="text" name="nombre_usuario" placeholder="Usuario" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <br>
    <button type="submit">Registrar</button>
</form>

<?php
require_once "../../Controller/UsuarioController.php";
UsuarioController::registrarAdministrador();
?>

</body>
</html>
