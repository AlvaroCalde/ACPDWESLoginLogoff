<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 11/11/2026
 * Controlador de la página de inicio público.
 */

if (isset($_REQUEST['login'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['registro'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'registro';
    header('Location: indexLoginLogoff.php');
    exit;
}

$aIdiomas = ['ES', 'EN', 'PT'];

if (isset($_REQUEST['lenguaje']) && in_array($_REQUEST['lenguaje'], $aIdiomas)) {
    setcookie('idioma', $_REQUEST['lenguaje'], time() + 60 * 60 * 24 * 7, '/');
    header('Location: indexLoginLogoff.php');
    exit;
}

$idiomaActual = $_COOKIE['idioma'] ?? 'ES';

require_once $aVistas['layout'];

