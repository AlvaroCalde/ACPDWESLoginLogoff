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
            'Codigo'                  => trim($_REQUEST['usuario']),
            'Descripcion'             => trim($_REQUEST['usuario']),
            'NumConexiones'           => 1,
            'FechaHoraUltimaConexion' => date('Y-m-d H:i:s'),
            'Perfil'                  => 'usuario'
        ];
        $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
        $_SESSION['paginaEnCurso'] = 'inicioPrivado';
        header('Location: indexLoginLogoff.php');
        exit;
    }
}

require_once $aVistas['layout'];

