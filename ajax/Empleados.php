<?php
header('Content-Type: application/json');
require_once "../Config/Conexion.php";

$id_especialidad = $_GET['especialidad'] ?? null;

if (!$id_especialidad) {
    echo json_encode([]);
    exit;
}

$stmt = Conexion::conectar()->prepare("SELECT e.id_empleado, e.nombre, e.apellido FROM empleado e WHERE e.id_especialidad = :id_especialidad ORDER BY e.apellido, e.nombre");
$stmt->bindValue(':id_especialidad', $id_especialidad, PDO::PARAM_INT);
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));