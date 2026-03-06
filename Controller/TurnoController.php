<?php
require_once __DIR__ . '/../Model/Turno.php';

class TurnoController {

    public static function listarTurnos() {
        return Turno::listarTurnos();
    }


    public static function listarTurnosEmpleado($id_empleado = null) {

        if ($id_empleado === null) {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['id_empleado'])) {
                return [];
            }

            $id_empleado = (int)$_SESSION['id_empleado'];
        }

        return Turno::listarTurnosEmpleado($id_empleado);
    }

    public static function listarTurnosCliente($id_cliente = null) {

        if ($id_cliente === null) {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['id_cliente'])) {
                return [];
            }

            $id_cliente = (int)$_SESSION['id_cliente'];
        }

        return Turno::listarTurnosCliente($id_cliente);
    }
        public static function crearTurno($data)
        {
            $ok = Turno::crearTurno($data);

            if (!$ok) {
                return [
                    'ok' => false,
                    'mensaje' => 'Ese horario ya está ocupado'
                ];
            }

            return ['ok' => true];
        }


    public static function obtenerHorariosDisponibles($id_empleado, $fecha) {
    return Turno::horariosDisponibles($id_empleado, $fecha);    
    }

        public static function cambiarEstado($id_turno, $id_estado)
    {
        return Turno::cambiarEstado($id_turno, $id_estado);
    }

}
