
<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../Login.php");
    exit;
}

require_once __DIR__ . '/../../Controller/HorarioController.php';
require_once __DIR__ . '/../../Model/Empleado.php';

$empleados = Empleado::listarEmpleados();
$errores   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_empleado  = $_POST['id_empleado'];
    $dias         = $_POST['dia_semana'];
    $horas_inicio = $_POST['hora_inicio'];
    $horas_fin    = $_POST['hora_fin'];

    $total     = count($dias);
    $alguno_ok = false;

    for ($i = 0; $i < $total; $i++) {
        $_POST['id_empleado'] = $id_empleado;
        $_POST['dia_semana']  = $dias[$i];
        $_POST['hora_inicio'] = $horas_inicio[$i];
        $_POST['hora_fin']    = $horas_fin[$i];

        $resultado = HorarioController::registrarHorario();

        if ($resultado === 'ok') {
            $alguno_ok = true;
        } else {
            $errores[] = "Franja " . ($i + 1) . " ({$dias[$i]} {$horas_inicio[$i]}-{$horas_fin[$i]}): {$resultado}";
        }
    }

    if ($alguno_ok && empty($errores)) {
        header("Location: Empleado.php?id=" . $id_empleado);
        exit;
    }
}

function opcionesHora($desde = '07:00', $hasta = '21:30') {
    $html  = '<option value="">--</option>';
    $start = strtotime($desde);
    $end   = strtotime($hasta);
    for ($t = $start; $t <= $end; $t += 1800) {
        $val   = date('H:i', $t);
        $html .= "<option value=\"{$val}\">{$val}</option>";
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/estilos.css">
    <title>Registrar horario</title>
</head>
<body>

<nav class="navbar">
    <a href="../administrador/Home.php" class="navbar-brand">🏥 Sistema de Turnos</a>
    <ul class="navbar-links">
        <li><a href="Listar.php">Horarios</a></li>
        <li><a href="../../logout.php" class="logout">Cerrar sesión</a></li>
    </ul>
</nav>

<div class="page page-md">
    <div class="page-header">
        <h2>Registrar horario</h2>
        <p>Podés agregar una o varias franjas horarias para el mismo empleado antes de guardar.</p>
    </div>

    <?php if (!empty($errores)): ?>
        <?php foreach ($errores as $e): ?>
            <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="card">
        <form method="POST" id="formHorario">

            <div class="form-group">
                <label for="id_empleado">Empleado</label>
                <select id="id_empleado" name="id_empleado" required>
                    <option value="">Seleccione empleado</option>
                    <?php foreach ($empleados as $e): ?>
                        <option value="<?= $e['id_empleado'] ?>">
                            <?= htmlspecialchars($e['nombre'] . ' ' . $e['apellido']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="franjas" style="display:flex; flex-wrap:wrap; gap:1rem; margin-top:1rem;">
                <div class="franja card" style="flex:1; min-width:220px; padding:1.25rem; box-shadow:none; border:1.5px solid #dce4ec;">
                    <strong style="color:var(--primary); font-size:0.88rem;">Franja 1</strong><br><br>

                    <div class="form-group">
                        <label>Día</label>
                        <select name="dia_semana[]" required>
                            <option value="">Seleccione día</option>
                            <option>Lunes</option>
                            <option>Martes</option>
                            <option>Miércoles</option>
                            <option>Jueves</option>
                            <option>Viernes</option>
                            <option>Sábado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Hora inicio</label>
                        <select name="hora_inicio[]" required>
                            <?= opcionesHora('07:00', '21:00') ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Hora fin</label>
                        <select name="hora_fin[]" required>
                            <?= opcionesHora('07:00', '21:30') ?>
                        </select>
                    </div>
                </div>
            </div>

            <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="button" onclick="agregarFranja()"
                        style="background:var(--bg-soft); color:var(--primary); border:1.5px solid #dce4ec;">
                    + Agregar franja
                </button>
                <button type="submit">Guardar horario</button>
            </div>

        </form>
    </div>

    <a href="Empleado.php?id=<?= $_GET['id_empleado'] ?? '' ?>" class="back-link">← Volver al empleado</a>
</div>

<script>
    let contador = 1;

    const diasOpciones = `
        <option value="">Seleccione día</option>
        <option>Lunes</option><option>Martes</option><option>Miércoles</option>
        <option>Jueves</option><option>Viernes</option><option>Sábado</option>
    `;

    function opcionesHora() {
        let html = '<option value="">--</option>';
        for (let h = 7 * 60; h <= 21 * 60 + 30; h += 30) {
            const hh = String(Math.floor(h / 60)).padStart(2, '0');
            const mm = String(h % 60).padStart(2, '0');
            html += `<option value="${hh}:${mm}">${hh}:${mm}</option>`;
        }
        return html;
    }

    function agregarFranja() {
        contador++;
        const div = document.createElement('div');
        div.className = 'franja card';
        div.style = 'flex:1; min-width:220px; padding:1.25rem; box-shadow:none; border:1.5px solid #dce4ec; position:relative;';
        div.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <strong style="color:var(--primary); font-size:0.88rem;">Franja ${contador}</strong>
                <button type="button" onclick="this.closest('.franja').remove()"
                        style="background:#fdecea; color:#721c24; border:1.5px solid #f5c6c2; padding:3px 9px; font-size:0.8rem; margin-top:0;">✕</button>
            </div>
            <div class="form-group">
                <label>Día</label>
                <select name="dia_semana[]" required>${diasOpciones}</select>
            </div>
            <div class="form-group">
                <label>Hora inicio</label>
                <select name="hora_inicio[]" required>${opcionesHora()}</select>
            </div>
            <div class="form-group">
                <label>Hora fin</label>
                <select name="hora_fin[]" required>${opcionesHora()}</select>
            </div>
        `;
        document.getElementById('franjas').appendChild(div);
    }
</script>

</body>
</html>