<?php
session_start();
require_once 'controlador/UsuarioControlador.php';

$accion=$_GET['accion'] ?? 'inicio';
$usuarioCtrl = new UsuarioControlador();

switch ($accion) {
    case 'login':
        include 'vistas/login.php';
        break;
    
    case 'procesarLogin':
        $usuarioCtrl->procesarLogin($_POST['usuario'], $_POST['clave']);
        break;
    
    case 'menu':
        include 'vistas/menu.php';
        break;    
    default:
        include 'vistas/inicio.php';
        break;
}

?>