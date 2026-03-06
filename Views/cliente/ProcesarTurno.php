
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 3) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/TurnoController.php';

$id_cliente  = $_SESSION['id_cliente'];
$id_servicio = $_POST['id_servicio'];
$id_horario  = $_POST['id_horario'];

TurnoController::crearTurno($id_cliente, $id_servicio, $id_horario);

header("Location: MisTurnos.php");
exit;
