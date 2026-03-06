
<?php
session_start();

require_once __DIR__ . '/../../Controller/TurnoController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    TurnoController::cambiarEstado(
        $_POST['id_turno'],
        4 // Cancelado
    );

    header("Location: MisTurnos.php");
    exit;
}
