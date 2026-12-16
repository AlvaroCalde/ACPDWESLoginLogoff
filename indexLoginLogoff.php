<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 11/11/2026
 * Controlador principal (Front Controller) de la aplicación Login/Logoff.
 */
require_once './config/configApp.php';

session_start();

if (!isset($_SESSION['paginaEnCurso']) || !isset($aControladores[$_SESSION['paginaEnCurso']])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
}

require_once $aControladores[$_SESSION['paginaEnCurso']];