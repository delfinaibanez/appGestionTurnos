<?php
require_once __DIR__ . '/TurnoController.php';

session_start();

// seguridad: solo empleados
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 2) {
    header("Location: ../Views/Login.php");
    exit;
}

if (!isset($_GET['id'], $_GET['estado'])) {
    header("Location: ../Views/empleados/Turnos.php");
    exit;
}

TurnoController::cambiarEstado(
    (int)$_GET['id'],
    (int)$_GET['estado']
);

header("Location: ../Views/empleados/Turnos.php");
exit;

