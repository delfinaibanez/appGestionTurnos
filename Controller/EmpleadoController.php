<?php
require_once __DIR__ . '/../Model/Usuario.php';
require_once __DIR__ . '/../Model/Empleado.php';

class EmpleadoController {

    public static function registrarEmpleado() {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }

    $datosUsuario = [
        "nombre_usuario" => ucfirst(strtolower($_POST['nombre'])) . ' ' . ucfirst(strtolower($_POST['apellido'])),
        "email"          => $_POST['email'],
        "password"       => password_hash($_POST['password'], PASSWORD_DEFAULT),
        "id_rol"         => 2
    ];

    $id_usuario = Usuario::registrarUsuario($datosUsuario);

    if ($id_usuario === 'duplicado') {
        $_SESSION['mensaje_error'] = 'Ya existe un empleado con ese email.';
        return false;
    }

    if (!$id_usuario) {
        return false;
    }

    $datosEmpleado = [
        "nombre"          => $_POST['nombre'],
        "apellido"        => $_POST['apellido'],
        "id_especialidad" => $_POST['id_especialidad'],
        "id_usuario"      => $id_usuario
    ];

    return Empleado::registrarEmpleado($datosEmpleado);
}

    public static function listarEmpleados() {
        return Empleado::listarEmpleados();
    }

    public static function obtenerEmpleado($id) {
        return Empleado::obtenerEmpleado($id);
    }

    public static function editarEmpleado($datos) {
        return Empleado::editarEmpleado($datos);
    }

    public static function eliminarEmpleado($id_empleado) {

        $respuesta = Empleado::eliminarEmpleado($id_empleado);

        if ($respuesta == "ok") {
            $_SESSION["mensaje"] = "Empleado eliminado correctamente.";
        } 
        elseif ($respuesta == "integridad") {
            $_SESSION["mensaje"] = "No se puede eliminar el empleado porque tiene horarios o turnos asociados.";
        } 
        else {
            $_SESSION["mensaje"] = "Error al eliminar empleado."; 
        }

        header("Location: listar.php");
        exit;
    }

    public static function obtenerEspecialidades() {
        return Empleado::obtenerEspecialidades();
    }
}
