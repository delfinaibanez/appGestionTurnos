
<?php
require_once __DIR__ . '/../Model/Especialidad.php';

class EspecialidadController {

    public static function listarEspecialidades() {
        return Especialidad::listarEspecialidades();
    }

    public static function registrarEspecialidad() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }

        $nombre    = trim($_POST['nombre']);
        $respuesta = Especialidad::registrarEspecialidad($nombre);

        if ($respuesta === "duplicado") {
            $_SESSION['mensaje'] = "Ya existe una especialidad con ese nombre.";
        } elseif ($respuesta) {
            $_SESSION['mensaje'] = "Especialidad registrada correctamente.";
        } else {
            $_SESSION['mensaje'] = "Error al registrar la especialidad.";
        }

        header("Location: Listar.php");
        exit;
    }

    public static function eliminarEspecialidad($id) {
        $respuesta = Especialidad::eliminarEspecialidad($id);

        if ($respuesta === "ok") {
            $_SESSION['mensaje'] = "Especialidad eliminada correctamente.";
        } elseif ($respuesta === "integridad") {
            $_SESSION['mensaje'] = "No se puede eliminar: hay empleados con esta especialidad asignada.";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar la especialidad.";
        }

        header("Location: Listar.php");
        exit;
    }
}