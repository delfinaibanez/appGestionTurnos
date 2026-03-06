<?php
require_once __DIR__ . '/../Model/Usuario.php';

class UsuarioController {

    public static function registrarAdministrador() {

        if (isset($_POST["nombre_usuario"])) {

            $datos = array(
                "nombre_usuario" => $_POST["nombre_usuario"],
                "email" => $_POST["email"],
                
                // Encriptar la contraseña antes de guardarla
                "password" => password_hash($_POST["password"], PASSWORD_DEFAULT),
                
                "id_rol" => 1 // ADMINISTRADOR
            );

            if (Usuario::registrarUsuario($datos)) {
                echo "Administrador registrado correctamente";
            } else {
                echo "Error al registrar administrador";
            }
        }
    }
}
