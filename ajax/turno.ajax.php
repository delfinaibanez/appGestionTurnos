
<?php
// ajax : Qué horarios tiene libres este médico en este día específico.
require_once __DIR__ . '/../Controller/TurnoController.php';

header('Content-Type: application/json');

if (!isset($_POST['id_empleado'], $_POST['fecha'])) {
    echo json_encode([]);
    exit;
}

$id_empleado = (int) $_POST['id_empleado'];
$fecha       = $_POST['fecha'];

$horarios = TurnoController::obtenerHorariosDisponibles($id_empleado, $fecha);

echo json_encode($horarios);
