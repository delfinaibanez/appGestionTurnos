<?php
require_once __DIR__ . '/../Config/Conexion.php';

class Login {

    public static function autenticar($email) {
        $db = Conexion::conectar();

        $stmt = $db->prepare("
            SELECT 
                u.id_usuario,
                u.nombre_usuario,
                u.email,
                u.password,
                u.id_rol,
                c.id_cliente,
                e.id_empleado
            FROM usuario u
            LEFT JOIN cliente c ON c.id_usuario = u.id_usuario
            LEFT JOIN empleado e ON e.id_usuario = u.id_usuario
            WHERE u.email = :email
            LIMIT 1
        ");

        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
