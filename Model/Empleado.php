<?php
require_once __DIR__ . '/../Config/Conexion.php';


if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

class Empleado {


    public static function registrarEmpleado($datos) {
        $db = Conexion::conectar();

        $stmt = $db->prepare(
            "INSERT INTO empleado (nombre, apellido, id_especialidad, id_usuario)
             VALUES (:nombre, :apellido, :id_especialidad, :id_usuario)"
        );

        $stmt->bindValue(":nombre",          $datos["nombre"]);
        $stmt->bindValue(":apellido",        $datos["apellido"]);
        $stmt->bindValue(":id_especialidad", $datos["id_especialidad"], PDO::PARAM_INT);
        $stmt->bindValue(":id_usuario",      $datos["id_usuario"],      PDO::PARAM_INT);

        return $stmt->execute();
    }

 
    public static function listarEmpleados() {
 
    $stmt = Conexion::conectar()->prepare("
        SELECT 
            e.*, 
            esp.nombre AS especialidad, 
            u.email 
        FROM empleado e
        LEFT JOIN especialidad esp ON esp.id_especialidad = e.id_especialidad
        INNER JOIN usuario u ON e.id_usuario = u.id_usuario
        ORDER BY e.id_empleado ASC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


  
    public static function obtenerEmpleado($id) {
        $stmt = Conexion::conectar()->prepare("
            SELECT e.*, esp.nombre AS especialidad
            FROM empleado e
            LEFT JOIN especialidad esp ON esp.id_especialidad = e.id_especialidad
            WHERE e.id_empleado = :id
        ");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function editarEmpleado($datos) {
        $stmt = Conexion::conectar()->prepare("
            UPDATE empleado 
            SET nombre          = :nombre,
                apellido        = :apellido,
                id_especialidad = :id_especialidad
            WHERE id_empleado = :id
        ");

        $stmt->bindValue(":nombre",          $datos["nombre"]);
        $stmt->bindValue(":apellido",        $datos["apellido"]);
        $stmt->bindValue(":id_especialidad", $datos["id_especialidad"], PDO::PARAM_INT);
        $stmt->bindValue(":id",              $datos["id_empleado"],     PDO::PARAM_INT);

        return $stmt->execute();
    }
  
    public static function eliminarEmpleado($id_empleado) {
    $db = Conexion::conectar();
    try {
        $db->beginTransaction();

    
        $stmtUsuario = $db->prepare("
            DELETE FROM usuario 
            WHERE id_usuario = (
                SELECT id_usuario FROM empleado WHERE id_empleado = :id
            )
        ");
        $stmtUsuario->bindValue(":id", $id_empleado, PDO::PARAM_INT);
        $stmtUsuario->execute();

    
        $stmt = $db->prepare("DELETE FROM empleado WHERE id_empleado = :id");
        $stmt->bindValue(":id", $id_empleado, PDO::PARAM_INT);
        $stmt->execute();

        $db->commit();
        return "ok";

    } catch (PDOException $e) {
        $db->rollBack();
        if ($e->getCode() == 23000) {
            return "integridad";
        }
        return "error";
    }
}

    // funcion para  obtener especialidades de la base de datos 
    public static function obtenerEspecialidades() {
        $stmt = Conexion::conectar()->prepare("
            SELECT id_especialidad, nombre
            FROM especialidad
            ORDER BY nombre
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //funcion para obtener especialidades de la base de datos por id

    public static function obtenerPorEspecialidad($especialidad) {
        $stmt = Conexion::conectar()->prepare("
            SELECT e.id_empleado, e.nombre, e.apellido
            FROM empleado e
            JOIN especialidad esp ON esp.id_especialidad = e.id_especialidad
            WHERE esp.nombre = :especialidad
            ORDER BY e.apellido, e.nombre
        ");
        $stmt->bindValue(':especialidad', $especialidad);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
