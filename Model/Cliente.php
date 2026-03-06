<?php
require_once __DIR__ . '/../Config/Conexion.php';


if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}
class Cliente {
    public static function registrarCliente($data) {
            $db = Conexion::conectar();

            $stmt = $db->prepare("
                INSERT INTO cliente (nombre, apellido, telefono, id_usuario)
                VALUES (:nombre, :apellido, :telefono, :id_usuario)
            ");

            $stmt->bindValue(':nombre', $data['nombre']);
            $stmt->bindValue(':apellido', $data['apellido']);
            $stmt->bindValue(':telefono', $data['telefono']);
            $stmt->bindValue(':id_usuario', $data['id_usuario']);

            $stmt->execute();
        }   

        public static function listarClientes() {
        $stmt = Conexion::conectar()->prepare("
            SELECT c.id_cliente, c.nombre, c.apellido, c.telefono, u.email
            FROM cliente c
            JOIN usuario u ON c.id_usuario = u.id_usuario
            ORDER BY c.id_cliente
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminarCliente($id_cliente) {
    $db = Conexion::conectar();
    try {
        $db->beginTransaction();

        // 1. Eliminar usuario asociado
        $stmtUsuario = $db->prepare("
            DELETE FROM usuario 
            WHERE id_usuario = (
                SELECT id_usuario FROM cliente WHERE id_cliente = :id
            )
        ");
        $stmtUsuario->bindValue(":id", $id_cliente, PDO::PARAM_INT);
        $stmtUsuario->execute();

        // 2. Eliminar cliente
        $stmt = $db->prepare("DELETE FROM cliente WHERE id_cliente = :id");
        $stmt->bindValue(":id", $id_cliente, PDO::PARAM_INT);
        $stmt->execute();

        $db->commit();
        return true;

    } catch (PDOException $e) {
        $db->rollBack();
        return false;
    }
}


    public static function obtenerPorUsuario($id_usuario) {
    $stmt = Conexion::conectar()->prepare("
        SELECT id_cliente
        FROM cliente
        WHERE id_usuario = :id
    ");
    $stmt->bindValue(':id', $id_usuario, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}
