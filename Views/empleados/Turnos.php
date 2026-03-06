
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 2) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/TurnoController.php';

$id_empleado = $_SESSION['id_empleado'] ?? null;
$turnos = TurnoController::listarTurnosEmpleado($id_empleado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Mis Turnos</title>
</head>
<body>

<nav class="navbar">
    <a href="Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="Home.php">Panel</a></li>
        <li><a href="../../Logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page">
    <div class="page-header">
        <h2>Mis turnos asignados</h2>
        <p>Confirmá los turnos en los que podrás brindar atención.</p>
    </div>

    <?php if (empty($turnos)): ?>
        <div class="card text-center">
            <p class="text-muted">No tenés turnos asignados.</p>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($turnos as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['cliente']) ?></td>
                    <td><?= htmlspecialchars($t['fecha']) ?></td>
                    <td><?= htmlspecialchars(substr($t['hora'], 0, 5)) ?></td>
                    <td>
                        <?php $estado = strtolower($t['estado']); ?>
                        <span class="badge badge-<?= $estado ?>">
                            <?= htmlspecialchars($t['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($t['estado'] === 'Pendiente'): ?>
                            <div class="table-actions">
                                <form method="POST" action="ActualizarEstado.php">
                                    <input type="hidden" name="id_turno" value="<?= $t['id_turno'] ?>">
                                    <input type="hidden" name="id_estado" value="2">
                                    <button type="submit" class="btn btn-success btn-sm">Aceptar</button>
                                </form>
                                <form method="POST" action="ActualizarEstado.php">
                                    <input type="hidden" name="id_turno" value="<?= $t['id_turno'] ?>">
                                    <input type="hidden" name="id_estado" value="3">
                                    <button type="submit" class="btn btn-danger btn-sm">Rechazar</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <a href="Home.php" class="back-link">← Volver al panel</a>
</div>

</body>
</html>