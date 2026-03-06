# 🏥 Sistema de Gestión de Turnos Médicos
**PHP** **MySQL** **MVC** **JavaScript**

Sistema web desarrollado en PHP puro y MySQL para la gestión de turnos médicos en una clínica. Permite coordinar la atención entre pacientes y profesionales de la salud a través de tres roles diferenciados, con validaciones de negocio, seguridad por sesiones y un panel de administración centralizado.

Desarrollado como proyecto final de la materia Base de Datos II.

## 📋 Tabla de Contenidos
- [Problemática](#-problemática)
- [Solución Propuesta](#-solución-propuesta)
- [Funcionalidades](#-funcionalidades)
- [Arquitectura](#-arquitectura)
- [Base de Datos](#-base-de-datos)
- [Stack Tecnológico](#-stack-tecnológico)
- [Cómo Empezar](#-cómo-empezar)
- [Autora](#-autora)

---

## 🎯 Problemática

Las clínicas y consultorios pequeños suelen gestionar sus turnos de forma manual — por teléfono, anotadores o planillas — lo que genera errores frecuentes como:

- Turnos dobles asignados al mismo profesional
- Cancelaciones sin registro formal
- Dificultad para organizar la agenda de cada médico
- Sin visibilidad centralizada del estado de los turnos
- Pacientes sin forma de consultar o cancelar sus citas

---

## ✨ Solución Propuesta

Un sistema web centralizado que permite a los pacientes solicitar turnos online eligiendo especialidad, profesional y horario disponible. Los profesionales gestionan su agenda desde un panel propio confirmando o rechazando citas, y el administrador supervisa todo el sistema desde un único lugar.

El sistema valida en tiempo real la disponibilidad de horarios, evita turnos duplicados y bloquea fechas pasadas o fines de semana no laborables.

---

## 🚀 Funcionalidades

### Rol Administrador
- ✅ CRUD de empleados con especialidad asignada
- ✅ CRUD de especialidades médicas
- ✅ Asignación de horarios por día y franja horaria con soporte de turnos partidos
- ✅ Visualización centralizada de todos los turnos del sistema con estado
- ✅ Gestión de clientes y usuarios del sistema
- ✅ Panel de control con acceso a todas las secciones
- ✅ Sesión con timeout automático de 15 minutos

### Rol Empleado
- ✅ Panel personal con sus turnos asignados
- ✅ Confirmar o rechazar turnos pendientes

### Rol Cliente
- ✅ Registro e inicio de sesión propio
- ✅ Solicitar turno con combos encadenados dinámicos (especialidad → profesional → fecha → horario disponible)
- ✅ Visualizar sus turnos activos con estado en tiempo real
- ✅ Cancelar turnos pendientes o confirmados

---

## 🏛️ Arquitectura

El proyecto sigue estrictamente el patrón de diseño **MVC (Modelo-Vista-Controlador)** para garantizar separación de responsabilidades y facilitar el mantenimiento.

**Modelo (`Model/`):** Clases PHP que representan las entidades del sistema y gestionan toda la comunicación con la base de datos MySQL a través de PDO.

**Vista (`Views/`):** Archivos PHP con HTML y CSS que presentan los datos al usuario. No contienen lógica de negocio. Organizadas por carpetas según el rol.

**Controlador (`Controller/`):** Intermediarios entre el Modelo y la Vista. Reciben las acciones del usuario, procesan la información llamando al Modelo y devuelven el resultado a la Vista.
```
appGestionTurnos/
├── Config/
│   └── Conexion.php
├── Controller/
│   ├── ClienteController.php
│   ├── EmpleadoController.php
│   ├── EspecialidadController.php
│   ├── HorarioController.php
│   ├── LoginController.php
│   ├── TurnoController.php
│   └── UsuarioController.php
├── Model/
│   ├── Cliente.php
│   ├── Empleado.php
│   ├── Especialidad.php
│   ├── Horario.php
│   ├── Turno.php
│   └── Usuario.php
├── Views/
│   ├── administrador/
│   ├── cliente/
│   ├── empleados/
│   ├── especialidades/
│   ├── Horarios/
│   ├── turnos/
│   └── Login.php
├── ajax/
├── css/
├── js/
├── index.php
└── Logout.php
```

---

## 💾 Base de Datos

La base de datos está diseñada en **3FN (Tercera Forma Normal)** con las siguientes tablas: `usuario`, `rol_usuario`, `cliente`, `empleado`, `especialidad`, `horario`, `turno`, `estado_turno`.

### Objetos de base de datos implementados

| Tipo | Nombre | Descripción |
|------|--------|-------------|
| Vista | `vw_turnos_completos` | Listado completo de turnos con JOIN de especialidad, cliente y empleado |
| Trigger | `trg_validar_turno_empleado` | Se ejecuta antes de cada INSERT en turno y valida que el empleado trabaje ese día |
| Función | `fn_turno_disponible` | Verifica si un horario está libre antes de insertar el turno |
| Procedimiento | `sp_cambiar_estado_turno` | Cambia el estado de un turno desde PHP con CALL |
| Transacciones | `crearTurno()` | Usa `beginTransaction/commit/rollBack` para garantizar integridad |

---
<img width="3582" height="2502" alt="DER_sistema_turnos" src="https://github.com/user-attachments/assets/4242f514-87e2-4d2e-a9cc-98c5af6acd9a" />

## 🛠️ Stack Tecnológico

| Tecnología | Uso |
|------------|-----|
| PHP 8 | Backend, lógica de negocio, MVC |
| MySQL | Base de datos relacional |
| JavaScript / AJAX | Combos encadenados dinámicos sin recarga de página |
| HTML / CSS | Vistas y estilos personalizados |
| PDO | Conexión segura con prepared statements |


## 👩‍💻 Autora

**Delfina**
GitHub: [@delfinaibanez](https://github.com/delfinaibanez)
