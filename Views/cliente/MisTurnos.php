
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 3) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/TurnoController.php';

$id_cliente = $_SESSION['id_cliente'] ?? null;
$turnos = TurnoController::listarTurnosCliente($id_cliente);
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
        <li><a href="SolicitarTurno.php">Solicitar turno</a></li>
        <li><a href="../../Logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page">
    <div class="page-header">
        <h2>Mis turnos</h2>
        <p>Listado cronológico de tus citas. Los turnos anteriores aparecen primero.</p>
    </div>

    <?php if (empty($turnos)): ?>
        <div class="card text-center">
            <p class="text-muted">No tenés turnos solicitados.</p>
            <a href="SolicitarTurno.php" class="btn mt-2">Solicitar un turno</a>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Profesional</th>
                    <th>Especialidad</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($turnos as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['fecha']) ?></td>
                    <td><?= htmlspecialchars(substr($t['hora'], 0, 5)) ?></td>
                    <td><?= htmlspecialchars($t['empleado']) ?></td>
                    <td><?= htmlspecialchars($t['especialidad']) ?></td>
                    <td>
                        <?php
                        $estado = strtolower($t['estado']);
                        ?>
                        <span class="badge badge-<?= $estado ?>">
                            <?= htmlspecialchars($t['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($t['estado'] === 'Pendiente' || $t['estado'] === 'Confirmado'): ?>
                            <form method="POST" action="CancelarTurno.php">
                                <input type="hidden" name="id_turno" value="<?= $t['id_turno'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" style="background:#fdecea;color:#721c24;border:1.5px solid #f5c6c2;">
                                    Cancelar
                                </button>
                            </form>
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