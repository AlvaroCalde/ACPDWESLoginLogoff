<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 18/12/2026
 * Configuración de rutas de controladores, vistas, estilos y títulos.
 */
$aControladores = [
    'inicioPublico'   => 'controller/cInicioPublico.php',
    'login'           => 'controller/cLogin.php',
    'registro'        => 'controller/cRegistro.php',
    'inicioPrivado'   => 'controller/cInicioPrivado.php',
    'detalle'         => 'controller/cDetalle.php',
    'editarPerfil'    => 'controller/cEditarPerfil.php',
    'cambiarPassword' => 'controller/cCambiarPassword.php',
    'borrarCuenta'    => 'controller/cBorrarCuenta.php'
];

$aVistas = [
    'layout'          => 'view/Layout.php',
    'inicioPublico'   => 'view/vInicioPublico.php',
    'login'           => 'view/vLogin.php',
    'registro'        => 'view/vRegistro.php',
    'inicioPrivado'   => 'view/vInicioPrivado.php',
    'detalle'         => 'view/vDetalle.php',
    'editarPerfil'    => 'view/vEditarPerfil.php',
    'cambiarPassword' => 'view/vCambiarPassword.php',
    'borrarCuenta'    => 'view/vBorrarCuenta.php'
];

$aEstilos = [
    'login'           => 'webroot/css/estilosLog.css',
    'registro'        => 'webroot/css/estilosReg.css',
    'inicioPrivado'   => 'webroot/css/estilosPriv.css',
    'detalle'         => 'webroot/css/estilosDet.css',
    'editarPerfil'    => 'webroot/css/estilosEdi.css',
    'cambiarPassword' => 'webroot/css/estilosCam.css',
    'borrarCuenta'    => 'webroot/css/estilosEli.css'
];

$aTitulos = [
    'inicioPublico'   => 'Inicio público',
    'login'           => 'Login',
    'registro'        => 'Registro',
    'inicioPrivado'   => 'Inicio Privado',
    'detalle'         => 'Detalles',
    'editarPerfil'    => 'Editar usuario',
    'cambiarPassword' => 'Cambio de Contraseña',
    'borrarCuenta'    => 'Editar usuario'
];

