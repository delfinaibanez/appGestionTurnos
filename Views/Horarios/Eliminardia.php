<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/HorarioController.php';

$id_empleado = $_GET['id_empleado'] ?? null;
$dia         = $_GET['dia'] ?? null;

if ($id_empleado && $dia) {
    HorarioController::eliminarPorEmpleadoYDia($id_empleado, $dia);
}

header("Location: Empleado.php?id=" . $id_empleado);
exit;


















