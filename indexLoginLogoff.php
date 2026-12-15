<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 09/12/2026
 * Punto de entrada del proyecto Login/Logoff.
 */
require_once './config/configApp.php';

session_start();

// Si no hay ninguna página en curso en la sesión, cargamos el inicio público por defecto
if (!isset($_SESSION['paginaEnCurso']) || !isset($aControladores[$_SESSION['paginaEnCurso']])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
}

require_once $aControladores[$_SESSION['paginaEnCurso']];