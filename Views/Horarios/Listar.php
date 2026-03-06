
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/HorarioController.php';

$horarios = HorarioController::listarHorarios();

$agrupado = [];
foreach ($horarios as $h) {
    $empleado = $h['nombre'] . ' ' . $h['apellido'];
    $dia      = $h['dia_semana'];
    $agrupado[$empleado][$dia][] = $h;
}

$ordenDias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Horarios</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="../administrador/Home.php">Panel</a></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page">
    <div class="page-header">
        <h2>Horarios</h2>
        <p>Listado de horarios de los empleados registrados en el sistema.</p>
    </div>

    <?php if (empty($agrupado)): ?>
        <div class="card text-center">
            <p class="text-muted">No hay horarios registrados.</p>
            <a href="Registrar.php" class="btn mt-2">Registrar horario</a>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th>Día</th>
                    <th>Franjas horarias</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody> 
            <?php foreach ($agrupado as $empleado => $dias):
                uksort($dias, function($a, $b) use ($ordenDias) {
                    return array_search($a, $ordenDias) - array_search($b, $ordenDias);
                });
                $totalDias   = count($dias);
                $diaContador = 0;
            ?>
                <?php foreach ($dias as $dia => $franjas):
                    $diaContador++;
                    $totalFranjas = count($franjas);
                ?>
                <tr>
                    <?php if ($diaContador === 1): ?>
                        <td rowspan="<?= $totalDias ?>" style="font-weight:600;">
                            <?= htmlspecialchars($empleado) ?>
                        </td>
                    <?php endif; ?>

                    <td><?= htmlspecialchars($dia) ?></td>

                    <td>
                        <?php foreach ($franjas as $f): ?>
                            <span style="display:inline-flex; align-items:center; gap:6px; margin-bottom:2px;">
                                <?= substr($f['hora_inicio'], 0, 5) ?> — <?= substr($f['hora_fin'], 0, 5) ?>
                                <a href="Eliminar.php?id=<?= $f['id_horario'] ?>"
                                   onclick="return confirm('¿Eliminar esta franja?')"
                                   class="btn btn-danger btn-sm" style="padding:2px 7px; margin-top:0;">✕</a>
                            </span><br>
                        <?php endforeach; ?>
                    </td>

                    <td>
                        <?php if ($totalFranjas > 1): ?>
                            <a href="EliminarDia.php?id_empleado=<?= $franjas[0]['id_empleado'] ?>&dia=<?= urlencode($dia) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar todas las franjas del <?= $dia ?>?')">
                               Eliminar día
                            </a>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        <a href="Registrar.php" class="btn">+ Registrar horario</a>
    </div>
    <?php endif; ?>

    <a href="../administrador/Home.php" class="back-link">← Volver al panel</a>
</div>

</body>
</html>