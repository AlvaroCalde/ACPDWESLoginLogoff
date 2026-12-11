<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 11/11/2026
 * Controlador de la página de inicio público.
 */

// Idiomas disponibles
$aIdiomas = ['ES', 'EN', 'PT'];

// Si se pulsa el botón de login, cambiamos la página en curso y recargamos el index
if (isset($_REQUEST['login'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Si se pulsa el botón de registro, cambiamos la página en curso y recargamos el index
if (isset($_REQUEST['registro'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'registro';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Si el usuario pulsa una bandera, guardamos el idioma en la cookie durante una semana
if (isset($_REQUEST['lenguaje']) && in_array($_REQUEST['lenguaje'], $aIdiomas)) {
    setcookie('idioma', $_REQUEST['lenguaje'], time() + 60 * 60 * 24 * 7, '/');
    header('Location: indexLoginLogoff.php');
    exit;
}

// Variable para la vista (evita warnings si la cookie aún no existe)
$idiomaActual = $_COOKIE['idioma'] ?? 'ES';

// Cargamos el layout principal
require_once $aVistas['layout'];

