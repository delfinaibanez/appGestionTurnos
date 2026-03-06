<?php
require_once __DIR__ . '/../Model/Horario.php';
require_once __DIR__ . '/../Model/Empleado.php';

class HorarioController {

    public static function registrarHorario() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $id_empleado = $_POST['id_empleado'];
        $dia_semana  = $_POST['dia_semana'];
        $hora_inicio = $_POST['hora_inicio'];
        $hora_fin    = $_POST['hora_fin'];

        // 1️⃣ Validar que hora_fin > hora_inicio
        if ($hora_fin <= $hora_inicio) {
            return 'La hora de fin debe ser mayor a la hora de inicio.';
        }

        // 2️⃣ Verificar si ya existe una franja que se superponga ese día para ese empleado
        $existentes = Horario::listarPorEmpleadoYDia($id_empleado, $dia_semana);

        foreach ($existentes as $h) {
            $ini_ex = $h['hora_inicio'];
            $fin_ex = $h['hora_fin'];

            // Hay superposición si la nueva franja se cruza con alguna existente
            if ($hora_inicio < $fin_ex && $hora_fin > $ini_ex) {
                return "Ya existe una franja horaria ese día que se superpone ({$ini_ex} - {$fin_ex}).";
            }
        }

        $datos = [
            "id_empleado" => $id_empleado,
            "dia_semana"  => $dia_semana,
            "hora_inicio" => $hora_inicio,
            "hora_fin"    => $hora_fin,
        ];

        Horario::registrarHorario($datos);
        return 'ok';
    }

    public static function listarHorarios() {
        return Horario::listarHorarios();
    }

    public static function obtenerHorario($id) {
        return Horario::obtenerHorario($id);
    }

    public static function eliminarHorario($id) {
        Horario::eliminarHorario($id);
    }

    public static function listarPorEmpleado($id_empleado) {
        return Horario::listarPorEmpleado($id_empleado);
    }


    public static function eliminarPorEmpleadoYDia($id_empleado, $dia) {
    Horario::eliminarPorEmpleadoYDia($id_empleado, $dia);
}
}