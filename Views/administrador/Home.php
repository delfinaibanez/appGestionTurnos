<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../Login.php");
    exit;
}

if ($_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

$timeout = 900;

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        header('Location: ../Login.php');
        exit;
    }
}

$_SESSION['last_activity'] = time();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Panel Administrador</title>
</head>
<body>

<nav class="navbar">
    <a href="Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><span style="color:var(--primary-light); font-size:0.88rem;">Panel <strong style="color:white">Administrador</strong></span></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page">
    <div class="page-header">
        <h2>Panel Administrador</h2>
        <p>Administrá turnos, empleados, clientes y especialidades desde un solo lugar.</p>
    </div>

    <div class="panel-grid">
        <a href="../empleados/Listar.php" class="panel-card">
            <span class="icon">👨‍💼</span>
            <span class="title">Empleados</span>
            <span class="desc">Registrá y gestioná el equipo médico</span>
        </a>
        <a href="../cliente/Listar.php" class="panel-card">
            <span class="icon">👥</span>
            <span class="title">Gestion Usuarios</span>
            <span class="desc">Supervisá la base de Pacientes y Empleados</span>
        </a>
        <a href="../turnos/Listar.php" class="panel-card">
            <span class="icon">📅</span>
            <span class="title">Turnos</span>
            <span class="desc">Consultá y administrá las citas</span>
        </a>
        <a href="../especialidades/Listar.php" class="panel-card">
            <span class="icon">🏥</span>
            <span class="title">Especialidades</span>
            <span class="desc">Gestioná las especialidades médicas</span>
        </a>
    </div>
</div>

</body>
</html>