<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/HorarioController.php';

$empleado = $_GET['empleado'] ?? null;
HorarioController::eliminarHorario($_GET['id']);
header("Location: Empleado.php?id=" . $empleado);
exit;


















