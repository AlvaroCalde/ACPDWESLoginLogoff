<?php
require_once './core/231018libreriaValidacion.php';
//require_once './model/DBPDO.php';
//require_once './model/Usuario.php';
//require_once './model/UsuarioPDO.php';

$aControladores = [
    'inicioPublico' => 'controller/cInicioPublico.php',
    'login'         => 'controller/cLogin.php',
    'registro'      => 'controller/cRegistro.php',
    'inicioPrivado' => 'controller/cInicioPrivado.php',
    'error'         => 'controller/cError.php'
];

$aVistas = [
    'layout'        => 'view/Layout.php',
    'inicioPublico' => 'view/vInicioPublico.php',
    'login'         => 'view/vLogin.php',
    'registro'      => 'view/vRegistro.php',
    'inicioPrivado' => 'view/vInicioPrivado.php',
    'error'         => 'view/vError.php'
];

