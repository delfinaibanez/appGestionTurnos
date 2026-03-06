<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/EmpleadoController.php';

if (isset($_GET['id'])) {
    EmpleadoController::eliminarEmpleado($_GET['id']);
}

header("Location: Listar.php");
exit;