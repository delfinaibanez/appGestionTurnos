<?php
require_once __DIR__ . '/../Model/Cliente.php';
require_once __DIR__ . '/../Model/Usuario.php';

class ClienteController {

    public static function registrarCliente($data) {

        // 1️⃣ Crear USUARIO
        $idUsuario = Usuario::registrarUsuario([
            'nombre_usuario' => ucfirst(strtolower($data['nombre'])) . ' ' . ucfirst(strtolower($data['apellido'])),
            'email'          => $data['email'],
            'password'       => password_hash($data['password'], PASSWORD_DEFAULT),
            'id_rol'         => 3
        ]);

        if ($idUsuario === 'duplicado') {
            return ['ok' => false, 'mensaje' => 'Ya existe una cuenta con ese email.'];
        }

        if (!$idUsuario) {
            return ['ok' => false, 'mensaje' => 'Error al crear el usuario.'];
        }

        // Crear CLIENTE
        Cliente::registrarCliente([
            'nombre'     => $data['nombre'],
            'apellido'   => $data['apellido'],
            'telefono'   => $data['telefono'],
            'id_usuario' => $idUsuario
        ]);

        return ['ok' => true];
    }
    public static function listarClientes() {
        return Cliente::listarClientes();
    }

    public static function eliminarCliente($id_cliente) {
        Cliente::eliminarCliente($id_cliente);
    }
}
