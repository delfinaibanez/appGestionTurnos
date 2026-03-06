<?php
require_once __DIR__ . '/../Model/LoginModel.php';

class LoginController {

    public static function login() {

        if (!isset($_POST['email'], $_POST['password'])) {
            return;
        }

        $usuario = Login::autenticar(trim($_POST['email']));

        if ($usuario && password_verify($_POST['password'], $usuario['password'])) {

            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            session_regenerate_id(true);

            $_SESSION['id_usuario'] = (int)$usuario['id_usuario'];
            $_SESSION['id_rol']     = (int)$usuario['id_rol'];
            $_SESSION['usuario']    = $usuario['nombre_usuario'];

            // CLIENTE
            if (!empty($usuario['id_cliente'])) {
                $_SESSION['id_cliente'] = (int)$usuario['id_cliente'];
            }

            // EMPLEADO
            if (!empty($usuario['id_empleado'])) {
                $_SESSION['id_empleado'] = (int)$usuario['id_empleado'];
            }

            $_SESSION['last_activity'] = time();

            // Redirecciones
            if ($usuario['id_rol'] == 1) {
                header("Location: administrador/Home.php");
            } elseif ($usuario['id_rol'] == 2) {
                header("Location: empleados/Home.php");
            } else {
                header("Location: cliente/Home.php");
            }
            exit;
        }

        echo "<p style='color:red'>Email o contraseña incorrectos</p>";
    }
}
