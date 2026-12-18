<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 18/12/2026
 * Controlador de la página eliminarPerfil / borrarCuenta (sin modelo).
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

if (isset($_REQUEST['eliminar'])) {
    // Sin modelo: destruye la sesión y vuelve al inicio público
    session_unset();
    session_destroy();
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];