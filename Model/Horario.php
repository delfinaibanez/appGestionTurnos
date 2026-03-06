<?php
require_once __DIR__ . '/../Config/Conexion.php';



if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}
class Horario {

    public static function registrarHorario($datos) {

        $stmt = Conexion::conectar()->prepare(
            "INSERT INTO horario (id_empleado, dia_semana, hora_inicio, hora_fin)
             VALUES (:id_empleado, :dia_semana, :hora_inicio, :hora_fin)"
        );

        $stmt->bindValue(":id_empleado", $datos["id_empleado"], PDO::PARAM_INT);
        $stmt->bindValue(":dia_semana", $datos["dia_semana"]);
        $stmt->bindValue(":hora_inicio", $datos["hora_inicio"]);
        $stmt->bindValue(":hora_fin", $datos["hora_fin"]);

        return $stmt->execute();
    }

    public static function listarHorarios() {

        $stmt = Conexion::conectar()->prepare(
            "SELECT h.*, e.nombre, e.apellido
             FROM horario h
             JOIN empleado e ON h.id_empleado = e.id_empleado"
        );

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerHorario($id) {

        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM horario WHERE id_horario = :id"
        );
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    

    public static function eliminarHorario($id) {

        $stmt = Conexion::conectar()->prepare(
            "DELETE FROM horario WHERE id_horario = :id"
        );
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);

        return $stmt->execute();
    }


   
   public static function listarPorEmpleado($id_empleado) {
    $stmt = Conexion::conectar()->prepare(
        "SELECT * 
         FROM horario 
         WHERE id_empleado = :id
         ORDER BY dia_semana, hora_inicio"
    );

    $stmt->bindValue(":id", $id_empleado, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
  

    public static function listarPorEmpleadoYDia($id_empleado, $dia_semana) {
        $stmt = Conexion::conectar()->prepare("
            SELECT hora_inicio, hora_fin
            FROM horario
            WHERE id_empleado = :id_empleado
            AND LOWER(dia_semana) = LOWER(:dia_semana)
        ");
        $stmt->bindValue(':id_empleado', $id_empleado, PDO::PARAM_INT);
        $stmt->bindValue(':dia_semana', $dia_semana);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function eliminarPorEmpleadoYDia($id_empleado, $dia) {
    $stmt = Conexion::conectar()->prepare("
        DELETE FROM horario 
        WHERE id_empleado = :id_empleado 
        AND LOWER(dia_semana) = LOWER(:dia)
    ");
    $stmt->bindValue(':id_empleado', $id_empleado, PDO::PARAM_INT);
    $stmt->bindValue(':dia', $dia);
    return $stmt->execute();
}


}

