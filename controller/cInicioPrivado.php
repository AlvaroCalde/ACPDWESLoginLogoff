<?php
if (!isset($_SESSION['usuarioTemporal'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['salir'])) {
    unset($_SESSION['usuarioTemporal']);
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];

