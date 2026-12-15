<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 15/12/2026
 * Controlador temporal de Login (sin modelo).
 */

// Volver al inicio público
if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Ir a registro
if (isset($_REQUEST['registro'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'registro';
    header('Location: indexLoginLogoff.php');
    exit;
}

$aErrores = [
    'codUsuario' => null,
    'password'   => null
];

// Validación temporal básica sin base de datos
if (isset($_REQUEST['entrar'])) {
    if (empty(trim($_REQUEST['codUsuario'] ?? ''))) {
        $aErrores['codUsuario'] = 'Introduce un usuario.';
    }
    if (empty(trim($_REQUEST['password'] ?? ''))) {
        $aErrores['password'] = 'Introduce una contraseña.';
    }

    if ($aErrores['codUsuario'] === null && $aErrores['password'] === null) {
        $_SESSION['usuarioTemporal'] = htmlspecialchars(trim($_REQUEST['codUsuario']));
        $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
        $_SESSION['paginaEnCurso'] = 'inicioPrivado';
        header('Location: indexLoginLogoff.php');
        exit;
    }
}

require_once $aVistas['layout'];

