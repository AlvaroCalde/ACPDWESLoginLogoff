<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 11/11/2026
 * Punto de entrada (Front Controller) del proyecto Login/Logoff.
 */
require_once './config/configApp.php';
require_once './config/configDBPDO.php';

session_start();

// Si no hay ninguna página en curso en la sesión, cargamos el inicio público por defecto
if (!isset($_SESSION['paginaEnCurso'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
}

// Cargamos el controlador correspondiente a la página en curso
require_once $controladores[$_SESSION['paginaEnCurso']];