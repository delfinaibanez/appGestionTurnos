<?php
header('Content-Type: application/json');
require_once "../Config/Conexion.php";

$stmt = Conexion::conectar()->prepare("SELECT id_especialidad, nombre FROM especialidad ORDER BY nombre");
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));