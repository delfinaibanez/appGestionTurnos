<?php
require_once __DIR__ . '/../Config/Conexion.php';

date_default_timezone_set('America/Argentina/Buenos_Aires');
header('Content-Type: application/json');

$id_empleado = $_GET['id_empleado'] ?? null;
$fecha       = $_GET['fecha'] ?? null;

if (!$id_empleado || !$fecha) {
    echo json_encode([]);
    exit;
}

/*
|--------------------------------------------------------------------------
| 1️⃣ Bloquear fechas pasadas
|--------------------------------------------------------------------------
*/
$fechaHoy = date('Y-m-d');

if ($fecha < $fechaHoy) {
    echo json_encode([]);
    exit;
}

/*
|--------------------------------------------------------------------------
| 2️⃣ Verificar si el cliente ya tiene turno con este empleado ese día
|--------------------------------------------------------------------------
*/
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$id_cliente = $_SESSION['id_cliente'] ?? null;

if ($id_cliente) {
    $stmtCheck = Conexion::conectar()->prepare("
        SELECT COUNT(*)
        FROM turno
        WHERE id_cliente  = :id_cliente
          AND id_empleado = :id_empleado
          AND fecha       = :fecha
          AND id_estado NOT IN (3,4)
    ");
    $stmtCheck->execute([
        ':id_cliente'  => $id_cliente,
        ':id_empleado' => $id_empleado,
        ':fecha'       => $fecha,
    ]);

    if ($stmtCheck->fetchColumn() > 0) {
        echo json_encode(['error' => 'Ya tenés un turno con este profesional para esa fecha.']);
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| 3️⃣ Convertir fecha a día en español
|--------------------------------------------------------------------------
*/
$dias = [
    "Monday"    => "Lunes",
    "Tuesday"   => "Martes",
    "Wednesday" => "Miércoles",
    "Thursday"  => "Jueves",
    "Friday"    => "Viernes",
    "Saturday"  => "Sábado",
    "Sunday"    => "Domingo"
];

$diaIngles = date('l', strtotime($fecha));
$dia       = $dias[$diaIngles] ?? null;

if (!$dia) {
    echo json_encode([]);
    exit;
}

/*
|--------------------------------------------------------------------------
| 4️⃣ Buscar TODOS los horarios del empleado ese día (sin LIMIT)
|--------------------------------------------------------------------------
*/
$stmt = Conexion::conectar()->prepare("
    SELECT hora_inicio, hora_fin
    FROM horario
    WHERE id_empleado      = :id_empleado
      AND LOWER(dia_semana) = LOWER(:dia)
    ORDER BY hora_inicio
");
$stmt->bindValue(':id_empleado', $id_empleado, PDO::PARAM_INT);
$stmt->bindValue(':dia', $dia);
$stmt->execute();

$horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$horarios) {
    echo json_encode([]); // No trabaja ese día
    exit;
}

/*
|--------------------------------------------------------------------------
| 5️⃣ Generar bloques cada 30 minutos para cada franja horaria
|--------------------------------------------------------------------------
*/
$disponibles = [];

foreach ($horarios as $horario) {

    $horaInicio = strtotime($horario['hora_inicio']);
    $horaFin    = strtotime($horario['hora_fin']);

    for ($hora = $horaInicio; $hora < $horaFin; $hora += 1800) {

        $horaFormateada = date("H:i", $hora);

        // 🔒 Si es hoy, bloquear horas pasadas
        if ($fecha == date('Y-m-d')) {
            if (strtotime($horaFormateada) <= strtotime(date('H:i'))) {
                continue;
            }
        }

        // 🔥 Verificar si ese slot ya está ocupado
        $stmtTurno = Conexion::conectar()->prepare("
            SELECT COUNT(*)
            FROM turno
            WHERE fecha       = :fecha
              AND hora        = :hora
              AND id_empleado = :id_empleado
              AND id_estado NOT IN (3,4)
        ");
        $stmtTurno->execute([
            ':fecha'       => $fecha,
            ':hora'        => $horaFormateada . ":00",
            ':id_empleado' => $id_empleado,
        ]);

        if ($stmtTurno->fetchColumn() == 0) {
            $disponibles[] = $horaFormateada;
        }
    }
}

echo json_encode($disponibles);