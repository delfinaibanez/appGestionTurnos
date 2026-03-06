

<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/ClienteController.php';
require_once __DIR__ . '/../../Controller/EmpleadoController.php';

$lista_clientes = ClienteController::listarClientes();
$lista_empleados = EmpleadoController::listarEmpleados();

$usuarios_totales = [];

// PROCESAR CLIENTES
foreach ($lista_clientes as $cli) {
    $usuarios_totales[] = [
        'id'           => $cli['id_cliente'],
        'nombre'       => ($cli['nombre'] ?? '') . ' ' . ($cli['apellido'] ?? ''),
        'email'        => $cli['email'] ?? 'Sin email',
        'tipo'         => 'Cliente',
        'telefono'     => $cli['telefono'] ?? '-', // Guardamos teléfono
        'especialidad' => '-',                     // Cliente no tiene
        'url_del'      => 'Eliminar.php'
    ];
}

// PROCESAR EMPLEADOS
foreach ($lista_empleados as $emp) {
    $usuarios_totales[] = [
        'id'           => $emp['id_empleado'],
        'nombre'       => $emp['nombre'] ?? 'Sin nombre',
        'email'        => $emp['email'] ?? 'Revisar DB', 
        'tipo'         => 'Empleado',
        'telefono'     => '-',                     // Empleado (puedes agregarlo si tu DB lo tiene)
        'especialidad' => $emp['especialidad'] ?? 'General',
        'url_del'      => '../empleados/Eliminar.php'
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Usuarios del Sistema</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="../administrador/Home.php">Panel</a></li>
        <li><a href="../../Logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page">
    <div class="page-header">
        <h2>Listado de Clientes y Empleados</h2>
        <p>Visualización centralizada de usuarios activos en el sistema</p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Tipo</th>
        <th>Teléfono</th>
        <th>Especialidad</th>
        <th>Acciones</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($usuarios_totales as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= htmlspecialchars($user['nombre']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td>
            <span style="font-weight: bold; color: <?= ($user['tipo'] == 'Empleado') ? '#3498db' : '#2ecc71' ?>;">
                <?= $user['tipo'] ?>
            </span>
        </td>
        <td><?= htmlspecialchars($user['telefono']) ?></td> <td><?= htmlspecialchars($user['especialidad']) ?></td>
        <td>
            <div class="table-actions">
                <a href="<?= $user['url_del'] ?>?id=<?= $user['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar <?= $user['tipo'] ?>?')">Eliminar</a>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        <a href="../administrador/Home.php" class="back-link">← Volver al panel</a>
        <br>
        <a href="/Views/Horarios/Listar.php" class="back-link" style="display: inline-block; margin-top: 10px;">📅 Ver todos los horarios de los empleados</a>
    </div>
</div>

</body>
</html>