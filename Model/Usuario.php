<?php
require_once __DIR__ . '/../Config/Conexion.php';

class Usuario {

   public static function registrarUsuario($data) {
    $db = Conexion::conectar();
    try {
        $stmt = $db->prepare("INSERT INTO usuario (nombre_usuario, email, password, id_rol) 
                              VALUES (:nombre, :email, :pass, :rol)");

        $stmt->bindValue(':nombre', $data['nombre_usuario']);
        $stmt->bindValue(':email',  $data['email']);
        $stmt->bindValue(':pass',   $data['password']);
        $stmt->bindValue(':rol',    $data['id_rol']);

        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        return false;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            return 'duplicado';
        }
        return false;
    }
}
}
