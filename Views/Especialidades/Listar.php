
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/EspecialidadController.php';

if (isset($_SESSION["mensaje"])) {
    echo "<script>alert('" . $_SESSION["mensaje"] . "');</script>";
    unset($_SESSION["mensaje"]);
}

$especialidades = EspecialidadController::listarEspecialidades();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Especialidades</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="../administrador/Home.php">Panel</a></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-md">
    <div class="page-header">
        <h2>Especialidades</h2>
        <p>Visualización centralizada de especialidades activas en el sistema.</p>
    </div>

    <?php if (!$especialidades): ?>
        <div class="card text-center">
            <p class="text-muted">No hay especialidades registradas.</p>
            <a href="Registrar.php" class="btn mt-2">Agregar especialidad</a>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($especialidades as $esp): ?>
                <tr>
                    <td><?= $esp["id_especialidad"] ?></td>
                    <td><?= htmlspecialchars($esp["nombre"]) ?></td>
                    <td>
                        <a href="Eliminar.php?id=<?= $esp['id_especialidad'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Eliminar especialidad?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        <a href="Registrar.php" class="btn">+ Agregar especialidad</a>
    </div>
    <?php endif; ?>

    <a href="../administrador/Home.php" class="back-link">← Volver al panel</a>
</div>

</body>
</html>