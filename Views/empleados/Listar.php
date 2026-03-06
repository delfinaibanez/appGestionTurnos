
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/EmpleadoController.php';

if (isset($_SESSION["mensaje"])) {
    echo "<script>alert('" . $_SESSION["mensaje"] . "');</script>";
    unset($_SESSION["mensaje"]);
}

$empleados = EmpleadoController::listarEmpleados();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Empleados</title>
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
        <h2>Listado de empleados</h2>
        <p>Visualización centralizada de empleados activos en el sistema.</p>
    </div>

    <?php if (!$empleados): ?>
        <div class="card text-center">
            <p class="text-muted">No hay empleados registrados.</p>
            <a href="Registrar.php" class="btn mt-2">Registrar empleado</a>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Especialidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empleados as $emp): ?>
                <tr>
                    <td><?= $emp["id_empleado"] ?></td>
                    <td><?= htmlspecialchars($emp["nombre"]) ?></td>
                    <td><?= htmlspecialchars($emp["apellido"]) ?></td>
                    <td><?= htmlspecialchars($emp["especialidad"] ?? '') ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="Editar.php?id=<?= $emp['id_empleado'] ?>" class="btn btn-secondary btn-sm">Editar</a>
                            <a href="Eliminar.php?id=<?= $emp['id_empleado'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar empleado?')">Eliminar</a>
                            <a href="../Horarios/Empleado.php?id=<?= $emp['id_empleado'] ?>" class="btn btn-secondary btn-sm">Horarios</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        <a href="Registrar.php" class="btn">+ Registrar empleado</a>
    </div>
    <?php endif; ?>

    <a href="../administrador/Home.php" class="back-link">← Volver al panel</a>
</div>

</body>
</html>