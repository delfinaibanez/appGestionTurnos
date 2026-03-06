<?php
require_once __DIR__ . '/../Config/Conexion.php';

class Turno {


    // Listado de turnos usando la VISTA vw_turnos_completos
    public static function listarTurnos() {
        $stmt = Conexion::conectar()->prepare("
            SELECT * 
            FROM vw_turnos_completos
            ORDER BY fecha DESC, hora ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listarTurnosEmpleado($id_empleado) {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                t.id_turno,
                t.fecha,
                t.hora,
                CONCAT(c.nombre, ' ', c.apellido) AS cliente,
                e.nombre AS estado
            FROM turno t
            JOIN cliente c      ON t.id_cliente  = c.id_cliente
            JOIN estado_turno e ON t.id_estado   = e.id_estado
            WHERE t.id_empleado = :id_empleado
            ORDER BY t.fecha, t.hora
        ");
        $stmt->bindValue(':id_empleado', $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listarTurnosCliente($id_cliente) {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                t.id_turno,
                t.fecha,
                t.hora,
                CONCAT(emp.nombre, ' ', emp.apellido) AS empleado,
                esp.nombre AS especialidad,
                e.nombre AS estado
            FROM turno t
            JOIN estado_turno e   ON t.id_estado        = e.id_estado
            JOIN empleado emp     ON t.id_empleado       = emp.id_empleado
            JOIN especialidad esp ON emp.id_especialidad = esp.id_especialidad
            WHERE t.id_cliente = :id_cliente
            AND e.nombre NOT IN ('Cancelado')
            ORDER BY t.fecha, t.hora
        ");
        $stmt->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function crearTurno($data)
    {
        date_default_timezone_set('America/Argentina/Buenos_Aires');
        $db = Conexion::conectar();

        try {
            $db->beginTransaction();

            $fecha       = $data['fecha'];
            $hora        = $data['hora'] . ":00";
            $id_empleado = $data['id_empleado'];
            $id_cliente  = $data['id_cliente'];

            $ahora = new DateTime();
            $turno = new DateTime($fecha . ' ' . $hora);

        
            if ($turno < $ahora) {
                $db->rollBack();
                return false;
            }

          
            $dias = [
                "Monday" => "Lunes", "Tuesday" => "Martes", "Wednesday" => "Miércoles",
                "Thursday" => "Jueves", "Friday" => "Viernes", "Saturday" => "Sábado", "Sunday" => "Domingo"
            ];
            $dia = $dias[date('l', strtotime($fecha))] ?? null;

            if (!$dia) {
                $db->rollBack();
                return false;
            }

            $stmt = $db->prepare("
                SELECT hora_inicio, hora_fin
                FROM horario
                WHERE id_empleado = :id_empleado AND dia_semana = :dia
                LIMIT 1
            ");
            $stmt->execute([':id_empleado' => $id_empleado, ':dia' => $dia]);
            $horario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$horario || $hora < $horario['hora_inicio'] || $hora >= $horario['hora_fin']) {
                $db->rollBack();
                return false;
            }
            //--------------------------------------------------------------------------------
            // FUNCIÓN: fn_turno_disponible
            // Verifica si el horario está libre antes de insertar
            $stmt = $db->prepare("SELECT fn_turno_disponible(:id_empleado, :fecha, :hora)");
            $stmt->execute([
                ':id_empleado' => $id_empleado,
                ':fecha'       => $fecha,
                ':hora'        => $hora
            ]);

            if (!$stmt->fetchColumn()) {
                $db->rollBack();
                return false;
            }
            
            //  TRIGGER: trg_validar_turno_empleado se ejecuta automáticamente aquí
            // valida que el empleado trabaje ese día antes de permitir el INSERT

            $stmt = $db->prepare("
                INSERT INTO turno (id_cliente, id_empleado, fecha, hora, id_estado)
                VALUES (:id_cliente, :id_empleado, :fecha, :hora, 1)
            ");
            $stmt->execute([
                ':id_cliente'  => $id_cliente,
                ':id_empleado' => $id_empleado,
                ':fecha'       => $fecha,
                ':hora'        => $hora
            ]);

            return $db->commit();

        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return false;
        }
    }

    public static function horariosDisponibles($id_empleado, $fecha)
    {
        date_default_timezone_set('America/Argentina/Buenos_Aires');
        $db = Conexion::conectar();

        $fechaSeleccionada     = date('Y-m-d', strtotime($fecha));
        $hoy                   = date('Y-m-d');
        $timestampSeleccionado = strtotime($fechaSeleccionada);
        $timestampHoy          = strtotime($hoy);

        if ($timestampSeleccionado < $timestampHoy) {
            return [];
        }

        $diasIngles  = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
        $diasEspanol = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];
        $diaNombre   = str_replace($diasIngles, $diasEspanol, date('l', $timestampSeleccionado));

        $stmt = $db->prepare("SELECT hora_inicio, hora_fin FROM horario WHERE id_empleado = :id_empleado AND dia_semana = :dia LIMIT 1");
        $stmt->execute([':id_empleado' => $id_empleado, ':dia' => $diaNombre]);
        $horario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$horario) return [];

        $stmt = $db->prepare("SELECT DISTINCT DATE_FORMAT(hora, '%H:%i') FROM turno WHERE fecha = :fecha AND id_empleado = :id_empleado AND id_estado IN (1,2)");
        $stmt->execute([':fecha' => $fechaSeleccionada, ':id_empleado' => $id_empleado]);
        $ocupados = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $horasDisponibles = [];
        $inicio           = strtotime($horario['hora_inicio']);
        $fin              = strtotime($horario['hora_fin']);
        $ahoraTimestamp   = strtotime(date("H:i"));

        while ($inicio < $fin) {
            $horaGeneradaStr = date("H:i", $inicio);

            if ($fechaSeleccionada == $hoy) {
                if ($inicio <= $ahoraTimestamp) {
                    $inicio = strtotime("+30 minutes", $inicio);
                    continue;
                }
            }

            if (!in_array($horaGeneradaStr, $ocupados)) {
                $horasDisponibles[] = $horaGeneradaStr;
            }

            $inicio = strtotime("+30 minutes", $inicio);
        }

        return $horasDisponibles;
    }
     //  PROCEDIMIENTO: sp_cambiar_estado_turno
    // Llama al procedimiento almacenado para cambiar el estado del turno
    
    public static function cambiarEstado($id_turno, $id_estado) {
        $stmt = Conexion::conectar()->prepare(
            "CALL sp_cambiar_estado_turno(:id_turno, :id_estado)"
        );
        $stmt->bindValue(':id_turno',  $id_turno,  PDO::PARAM_INT);
        $stmt->bindValue(':id_estado', $id_estado, PDO::PARAM_INT);
        return $stmt->execute();
    }
}