
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/TurnoController.php';

$turnos = TurnoController::listarTurnos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Listado de Turnos</title>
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
        <h2>Listado de turnos</h2>
        <p>Visualización centralizada de turnos, empleados y clientes activos en el sistema.</p>
    </div>

    <?php if (empty($turnos)): ?>
        <div class="card text-center">
            <p class="text-muted">No hay turnos registrados.</p>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Empleado</th>
                    <th>Especialidad</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($turnos as $t): ?>
                <tr>
                    <td><?= $t['id_turno'] ?></td>
                    <td><?= htmlspecialchars($t['cliente']) ?></td>
                    <td><?= htmlspecialchars($t['empleado']) ?></td>
                    <td><?= htmlspecialchars($t['especialidad'] ?? '') ?></td>
                    <td><?= htmlspecialchars($t['fecha']) ?></td>
                    <td><?= htmlspecialchars(substr($t['hora'], 0, 5)) ?></td>
                    <td>
                        <?php $estado = strtolower($t['estado']); ?>
                        <span class="badge badge-<?= $estado ?>">
                            <?= htmlspecialchars($t['estado']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <a href="../administrador/Home.php" class="back-link">← Volver al panel</a>
</div>

</body>
</html>