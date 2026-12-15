<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 15/12/2026
 * Controlador de la ventana de Login.
 */

if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

$entradaOK = true;
$aError = [
    'usuario'    => null,
    'contrasena' => null
];
$usuarioEncontrado = true;

if (isset($_REQUEST['login'])) {
    $aError['usuario']    = validacionFormularios::comprobarAlfabetico($_REQUEST['usuario'] ?? '', 8, 4, 1);
    $aError['contrasena'] = validacionFormularios::validarPassword($_REQUEST['contrasena'] ?? '', 8, 4, 1, 1);

    foreach ($aError as $error) {
        if ($error !== null) {
            $entradaOK = false;
        }
    }

    if ($entradaOK) {
        $oUsuario = UsuarioPDO::validarUsuario($_REQUEST['usuario'], $_REQUEST['contrasena']);

        if ($oUsuario !== null) {
            $_SESSION['usuarioACPDWESLoginLogoff'] = $oUsuario;
            $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
            $_SESSION['paginaEnCurso'] = 'inicioPrivado';
            header('Location: indexLoginLogoff.php');
            exit;
        } else {
            $usuarioEncontrado = false;
        }
    }
}

require_once $aVistas['layout'];

