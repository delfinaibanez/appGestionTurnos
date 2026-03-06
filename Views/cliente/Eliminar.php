
<?php
require_once __DIR__ . '/../../Controller/ClienteController.php';

if (isset($_GET['id'])) {
    ClienteController::eliminarCliente($_GET['id']);
}

header("Location: Listar.php");
exit;
