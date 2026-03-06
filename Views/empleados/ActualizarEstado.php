<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 2) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/TurnoController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    TurnoController::cambiarEstado(
        $_POST['id_turno'],
        $_POST['id_estado']
    );
    header("Location: Turnos.php");
    exit;
}