
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 3) {
    header("Location: ../Login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Solicitar Turno</title>
</head>
<body>

<nav class="navbar">
    <a href="Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="MisTurnos.php">Mis turnos</a></li>
        <li><a href="../../Logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-md">
    <div class="page-header">
        <h2>Solicitar turno</h2>
        <p>Seleccioná la especialidad, el profesional y el horario que mejor te quede.</p>
    </div>

    <div class="card">
        <form id="formTurno" method="POST" action="GuardarTurno.php">

            <div class="form-group">
                <label for="especialidad">Especialidad</label>
                <select id="especialidad" name="especialidad">
                    <option value="">Seleccione especialidad</option>
                </select>
            </div>

            <div class="form-group">
                <label for="empleado">Profesional</label>
                <select id="empleado" name="id_empleado" disabled>
                    <option value="">Seleccione profesional</option>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha">Fecha</label>
                <input type="date" id="fecha" name="fecha" disabled>
            </div>

            <div class="form-group">
                <label for="hora">Horario</label>
                <select id="hora" name="hora" disabled>
                    <option value="">Seleccione horario</option>
                </select>
            </div>

            <button type="submit" id="btnEnviar" disabled class="btn-block">
                Solicitar turno
            </button>

        </form>
    </div>

    <a href="Home.php" class="back-link">← Volver al panel</a>
</div>

<script src="../../js/turnos.js"></script>
</body>
</html>