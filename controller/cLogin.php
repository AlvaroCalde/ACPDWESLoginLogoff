<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 15/12/2026
 * Controlador temporal de Login (sin modelo).
 */

if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

$aError = [
    'usuario'    => null,
    'contrasena' => null
];
$usuarioEncontrado = true;

if (isset($_REQUEST['login'])) {
    if (empty(trim($_REQUEST['usuario'] ?? ''))) {
        $aError['usuario'] = 'Introduce un usuario.';
    }
    if (empty(trim($_REQUEST['contrasena'] ?? ''))) {
        $aError['contrasena'] = 'Introduce una contraseña.';
    }

    if ($aError['usuario'] === null && $aError['contrasena'] === null) {
        $_SESSION['usuarioACPDWESLoginLogoff'] = [
            'T01_CodUsuario'              => trim($_REQUEST['usuario']),
            'T01_DescUsuario'             => trim($_REQUEST['usuario']),
            'T01_NumConexiones'           => 1,
            'T01_FechaHoraUltimaConexion' => date('Y-m-d H:i:s')
        ];
        $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
        $_SESSION['paginaEnCurso'] = 'inicioPrivado';
        header('Location: indexLoginLogoff.php');
        exit;
    }
}

require_once $aVistas['layout'];

