<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 16/12/2026
 * Controlador de la página Detalles.
 */

if (!isset($_SESSION['usuarioACPDWESLoginLogoff'])) {
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['volver'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];

