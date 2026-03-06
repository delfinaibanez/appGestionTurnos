<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    die('Cliente no identificado');
}

require_once __DIR__ . '/../../Controller/TurnoController.php';

/**
 * Persistencia del turno en la Base de Datos.
 * NOTA : Actualmente la especialidad se consulta vía JOIN con el empleado para obtener el nombre de la especialidad.
 * Para congelar el historial (trazabilidad) aquí se debería capturar y enviar también el 'id_especialidad'.
 */

TurnoController::crearTurno([
    'id_cliente'  => $_SESSION['id_cliente'],
    'id_empleado' => $_POST['id_empleado'],
    'fecha'       => $_POST['fecha'],
    'hora'        => $_POST['hora']
]);

header("Location: MisTurnos.php");
exit;
