<?php
require_once "autoloader.php";
session_start();

$gestor = new GestorPDO();
$controller = new ControllerPDO($gestor);
$userController = new UsuarioController($gestor);

$accion = $_GET['accion'] ?? 'index';

switch ($accion) {
    



}