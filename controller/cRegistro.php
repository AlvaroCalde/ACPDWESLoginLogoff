<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 18/12/2026
 * Controlador de la página de Registro (sin modelo).
 */

if (isset($_SESSION['usuarioACPDWESLoginLogoff'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

$entradaOK = true;
$aError = [
    'usuario'     => '',
    'contrasena'  => '',
    'descripcion' => ''
];

if (isset($_REQUEST['crearUsuario'])) {
    $usuario           = trim($_REQUEST['usuario'] ?? '');
    $contrasena        = $_REQUEST['contrasena'] ?? '';
    $segundaContrasena = $_REQUEST['segundaContrasena'] ?? '';
    $descripcion       = trim($_REQUEST['descripcion'] ?? '');

    // Validación temporal sin librería/modelo (mismos rangos que tu original)
    if ($usuario === '') {
        $aError['usuario'] = 'El usuario no puede estar vacío.';
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $usuario)) {
        $aError['usuario'] = 'El usuario solo puede contener letras y números.';
    } elseif (mb_strlen($usuario) < 4 || mb_strlen($usuario) > 8) {
        $aError['usuario'] = 'El usuario debe tener entre 4 y 8 caracteres.';
    }

    if (trim($contrasena) === '') {
        $aError['contrasena'] = 'La contraseña no puede estar vacía.';
    } elseif (mb_strlen($contrasena) < 4 || mb_strlen($contrasena) > 32) {
        $aError['contrasena'] = 'La contraseña debe tener entre 4 y 32 caracteres.';
    }

    if ($descripcion === '') {
        $aError['descripcion'] = 'La descripción no puede estar vacía.';
    } elseif (mb_strlen($descripcion) > 100) {
        $aError['descripcion'] = 'La descripción no puede superar los 100 caracteres.';
    }

    $aError['contrasena'] = $contrasena === $segundaContrasena
        ? $aError['contrasena']
        : 'Error al crear la cuenta, las contrasenas no son iguales';

    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
} else {
    $entradaOK = false;
}

if ($entradaOK) {
    $_SESSION['usuarioACPDWESLoginLogoff'] = [
        'Codigo'                  => trim($_REQUEST['usuario']),
        'Descripcion'             => trim($_REQUEST['descripcion']),
        'NumConexiones'           => 1,
        'FechaHoraUltimaConexion' => date('Y-m-d H:i:s'),
        'Perfil'                  => 'usuario'
    ];
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];

