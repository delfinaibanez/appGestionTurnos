<?php
require_once __DIR__ . '/../Config/Conexion.php';


if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}
class Especialidad {

    public static function listarEspecialidades() {
        $stmt = Conexion::conectar()->prepare("
            SELECT * FROM especialidad ORDER BY nombre
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrarEspecialidad($nombre) {
        try {
            $stmt = Conexion::conectar()->prepare("
                INSERT INTO especialidad (nombre) VALUES (:nombre)
            ");
            $stmt->bindValue(":nombre", $nombre);
            return $stmt->execute();
        } catch (PDOException $e) {
            // Código 23000 = duplicado (UNIQUE)
            if ($e->getCode() == 23000) {
                return "duplicado";
            }
            return "error";
        }
    }

    public static function eliminarEspecialidad($id) {
        try {
            $stmt = Conexion::conectar()->prepare("
                DELETE FROM especialidad WHERE id_especialidad = :id
            ");
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            return "ok";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return "integridad";
            }
            return "error";
        }
    }
}
