
<?php
require_once __DIR__ . '/../../Controller/HorarioController.php';

$id_empleado = $_GET['id'] ?? null;
if (!$id_empleado) {
    header("Location: ../empleados/Listar.php");
    exit;
}

$horarios = HorarioController::listarPorEmpleado($id_empleado);

// Agrupar por día y ordenar
$ordenDias = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
$agrupado  = [];
foreach ($horarios as $h) {
    $agrupado[$h['dia_semana']][] = $h;
}
uksort($agrupado, function($a, $b) use ($ordenDias) {
    return array_search($a, $ordenDias) - array_search($b, $ordenDias);
});
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Horarios del empleado</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="../empleados/Listar.php">Empleados</a></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-md">
    <div class="page-header">
        <h2>Horarios del empleado</h2>
        <p>Franjas horarias asignadas al profesional.</p>
    </div>

    <div class="mb-2">
        <a href="Registrar.php?id_empleado=<?= $id_empleado ?>" class="btn">+ Agregar horario</a>
    </div>

    <?php if (empty($horarios)): ?>
        <div class="card text-center">
            <p class="text-muted">No hay horarios registrados para este empleado.</p>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Desde</th>
                    <th>Hasta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($agrupado as $dia => $franjas): ?>
                    <?php foreach ($franjas as $i => $h): ?>
                    <tr>
                        <?php if ($i === 0): ?>
                            <td rowspan="<?= count($franjas) ?>" style="font-weight:600; vertical-align:middle;">
                                <?= htmlspecialchars($dia) ?>
                            </td>
                        <?php endif; ?>
                        <td><?= substr($h['hora_inicio'], 0, 5) ?></td>
                        <td><?= substr($h['hora_fin'], 0, 5) ?></td>
                        <td>
                            <a href="Eliminar.php?id=<?= $h['id_horario'] ?>&empleado=<?= $id_empleado ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar horario?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    <br><a href="/Views/Horarios/Listar.php" class="back-link">Ver todos los horarios de los empleados</a><br>

    <a href="../empleados/Listar.php" class="back-link">← Volver a empleados</a>
</div>

</body>
</html>