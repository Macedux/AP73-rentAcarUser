<?php
require_once "autoload.php";
session_start();

$gestor = new GestorPDO();
$controller = new VehiculoController($gestor);
$usuarioController = new UsuarioController($gestor);
$accion = $_GET['accion'] ?? 'index';

switch ($accion) {

    //controladores para usuarios
    case 'login':
        $usuarioController->login();
        break;
    case 'alta':
        $usuarioController->alta();
        break;
    case 'logout':
        $usuarioController->logout();
        break;
    //controladores para vehiculos. Tecnica fall-throught
    case 'crear':

    case 'editar':

    case 'eliminar':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=login');
            exit;
        }

        // Si está autenticado, dejamos que ejecute la acción
        if ($accion === 'crear')
            $controller->crear();
        if ($accion === 'editar')
            $controller->editar();
        if ($accion === 'eliminar')
           $controller->eliminar();
        break;
    default:
        $controller->index();
}
