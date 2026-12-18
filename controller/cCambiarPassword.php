<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 01/12/2026
 * Controlador de la página cambiarPassword (sin modelo).
 */

if (!isset($_SESSION['usuarioACPDWESLoginLogoff'])) {
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'editarPerfil';
    header('Location: indexLoginLogoff.php');
    exit;
}

$entradaOK = true;
$aError = [
    'contrasena'      => '',
    'nuevacontrasena' => ''
];

if (isset($_REQUEST['cambiar'])) {
    $contrasenaActual  = trim($_REQUEST['contrasena'] ?? '');
    $nuevaContrasena   = trim($_REQUEST['nuevacontrasena'] ?? '');
    $segundaContrasena = trim($_REQUEST['segundaContrasena'] ?? '');

    // Validación temporal sin librería/modelo
    if ($contrasenaActual === '') {
        $aError['contrasena'] = 'Error, la contraseña actual no puede estar vacía';
    }

    if ($nuevaContrasena === '') {
        $aError['nuevacontrasena'] = 'Error, la nueva contraseña no puede estar vacía';
    } elseif (mb_strlen($nuevaContrasena) < 4 || mb_strlen($nuevaContrasena) > 32) {
        $aError['nuevacontrasena'] = 'Error, la nueva contraseña debe tener entre 4 y 32 caracteres';
    }

    if (empty($aError['nuevacontrasena'])) {
        if ($nuevaContrasena !== $segundaContrasena) {
            $aError['nuevacontrasena'] = 'Error, las contraseñas no son iguales';
        } elseif ($nuevaContrasena === $contrasenaActual) {
            $aError['nuevacontrasena'] = 'Error, la nueva contraseña no puede ser igual a la anterior';
        }
    }

    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
} else {
    $entradaOK = false;
}

if ($entradaOK) {
    // Sin modelo: simulamos actualización y volvemos a editarPerfil
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'editarPerfil';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];

