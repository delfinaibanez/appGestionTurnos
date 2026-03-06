document.addEventListener('DOMContentLoaded', () => {
    console.log('turnos.js cargado');
    //  Enviar turnos
    const especialidad = document.getElementById('especialidad');
    const empleado = document.getElementById('empleado');
    const fecha = document.getElementById('fecha');
    
    // Bloquear fines de semana en selector de fecha
    fecha.addEventListener('input', function () {
       const seleccion = new Date(this.value);
        const dia = seleccion.getUTCDay();

        const hoy = new Date();
        hoy.setHours(0, 0, 0, 0);
        const seleccionDate = new Date(this.value + 'T00:00:00');

        if (seleccionDate < hoy) {
            alert("No podés seleccionar una fecha pasada.");
            this.value = "";
            hora.innerHTML = '<option value="">Seleccione horario</option>';
            hora.disabled = true;
            btnEnviar.disabled = true;
            return;
        }
        if (dia === 0 || dia === 6) {
            alert("No se atiende fines de semana.");
            this.value = "";
            hora.innerHTML = '<option value="">Seleccione horario</option>';
            hora.disabled = true;
            btnEnviar.disabled = true;
        }
    });

    const hora = document.getElementById('hora');
    const btnEnviar = document.getElementById('btnEnviar');

    const ajaxBase = '/ajax/'; // Base de URL para AJAX


 
    function safeJson(res) {
        if (!res.ok) throw new Error('Network status ' + res.status);
        return res.text().then(txt => {
            if (txt.trim().startsWith('<')) {
                const short = txt.trim().slice(0, 300);
                throw new Error('Respuesta HTML recibida: ' + short);
            }
            try {
                return JSON.parse(txt);
            } catch (e) {
                throw new Error('JSON inválido: ' + txt.slice(0, 300));
            }
        });
    }

    //  Cargar especialidades
    if (!especialidad) return console.warn('select especialidad no encontrado');
    fetch(ajaxBase + 'Especialidades.php')
        .then(safeJson)
        .then(data => {
            especialidad.innerHTML = '<option value="">Seleccione especialidad</option>';
            (data || []).forEach(e => {
                const val = e.id_especialidad ?? e.id ?? e.especialidad ?? '';
                const txt = e.especialidad ?? e.nombre ?? val;
                especialidad.innerHTML += `<option value="${val}">${txt}</option>`;
            });
            especialidad.disabled = false;
        })
        .catch(err => {
            console.error('Error cargando especialidades:', err);
            especialidad.innerHTML = '<option value="">Error al cargar</option>';
            especialidad.disabled = true;
        });

    especialidad.addEventListener('change', () => {
        empleado.disabled = true;
        empleado.innerHTML = '<option>Cargando...</option>';
        fecha.disabled = true;
        hora.innerHTML = '<option value="">Seleccione horario</option>';
        btnEnviar.disabled = true;

        fetch(ajaxBase + 'Empleados.php?especialidad=' + encodeURIComponent(especialidad.value))
            .then(safeJson)
            .then(data => {
                empleado.innerHTML = '<option value="">Seleccione empleado</option>';
                (data || []).forEach(e => {
                    const id = e.id_empleado ?? e.id ?? '';
                    const nombre = ((e.nombre || '') + ' ' + (e.apellido || '')).trim();
                    empleado.innerHTML += `<option value="${id}">${nombre}</option>`;
                });
                empleado.disabled = false;
            })
            .catch(err => {
                console.error('Error cargando empleados:', err);
                empleado.innerHTML = `<option value="">Error al cargar empleados</option>`;
                empleado.title = err.message || 'Error';
                empleado.disabled = true;
            });
    });

    empleado && empleado.addEventListener('change', () => {
        fecha.disabled = !empleado.value;
        hora.innerHTML = '<option value="">Seleccione horario</option>';
        hora.disabled = true;
        btnEnviar.disabled = true;
    });

    fecha && fecha.addEventListener('change', () => {
        if (!empleado.value || !fecha.value) return;
        hora.disabled = true;
        btnEnviar.disabled = true;
        hora.innerHTML = '<option>Cargando...</option>';

        fetch(ajaxBase + 'HorariosDisponibles.php?id_empleado=' + encodeURIComponent(empleado.value) + '&fecha=' + encodeURIComponent(fecha.value))
            .then(safeJson)
            .then(data => {
                //  Chequear si el servidor devolvió un error
                if (data.error) {
                    hora.innerHTML = '<option value="">Sin horarios disponibles</option>';
                    hora.disabled = true;
                    btnEnviar.disabled = true;
                    alert(data.error);
                    return;
                }

                hora.innerHTML = '<option value="">Seleccione horario</option>';
                (data || []).forEach(h => {
                    const val = h.hora ?? h;
                    hora.innerHTML += `<option value="${val}">${val}</option>`;
                });
                hora.disabled = false;
                btnEnviar.disabled = false;
            })
            .catch(err => {
                console.error('Error cargando horarios:', err);
                hora.innerHTML = '<option value="">Error</option>';
            });
    });
});