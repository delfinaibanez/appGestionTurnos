
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 3) {
    header("Location: ../../Login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Panel Cliente</title>
</head>
<body>

<nav class="navbar">
    <a href="Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><span style="color:var(--primary-light); font-size:0.88rem;">Bienvenido/a, <strong style="color:white"><?= htmlspecialchars($_SESSION['usuario']) ?></strong></span></li>
        <li><a href="../../Logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-md">
    <div class="page-header">
        <h2>Panel de Cliente</h2>
        
    </div>

    <div class="panel-grid">
        <a href="SolicitarTurno.php" class="panel-card">
            <span class="icon">📅</span>
            <span class="title">Solicitar turno</span>
            <span class="desc">Elegí especialidad, profesional y horario</span>
        </a>
        <a href="MisTurnos.php" class="panel-card">
            <span class="icon">📋</span>
            <span class="title">Mis turnos</span>
            <span class="desc">Consultá y gestioná tus citas</span>
        </a>
    </div>
</div>

</body>
</html>