<?php
require_once __DIR__ . '/../Model/Servicio.php';

class ServicioController {

    public static function registrarServicio() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }

        $datos = [
            "nombre" => $_POST["nombre"],
            "duracion_minutos" => $_POST["duracion_minutos"],
            "precio" => $_POST["precio"]
        ];

        return Servicio::registrarServicio($datos);
    }

    public static function listarServicios() {
        return Servicio::listarServicios();
    }

    public static function obtenerServicio($id) {
        return Servicio::obtenerServicio($id);
    }

    public static function editarServicio($datos) {
        return Servicio::editarServicio($datos);
    }

    public static function eliminarServicio($id) {
        return Servicio::eliminarServicio($id);
    }
}
