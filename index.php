<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: Views/Login.php");
    exit;
}

switch ($_SESSION['id_rol']) {
    case 1:
        header("Location: Views/administrador/Home.php");
        break;
    case 2:
        header("Location: Views/empleados/Home.php");
        break;
    case 3:
        header("Location: Views/cliente/Home.php");
        break;
    default:
        session_destroy();
        header("Location: Views/Login.php");
        break;
}
exit;
