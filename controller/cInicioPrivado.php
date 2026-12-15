<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 18/11/2026
 * Controlador de la página inicioPrivado.
 */

if (!isset($_SESSION['usuarioACPDWESLoginLogoff'])) {
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['cerrar'])) {
    session_unset();
    session_destroy();
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['detalles'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'detalle';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['editar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'editarPerfil';
    header('Location: indexLoginLogoff.php');
    exit;
}

$oUsuario = $_SESSION['usuarioACPDWESLoginLogoff'];

$descUsuario = $oUsuario->getDescUsuario();
$numConexiones = $oUsuario->getNumAccesos();

$fechaUltimaConexion = null;
if (!empty($oUsuario->getFechaHoraUltimaConexionAnterior())) {
    $oFechaUltimaConexion = new DateTime($oUsuario->getFechaHoraUltimaConexionAnterior());
    $fechaUltimaConexion = $oFechaUltimaConexion->format('d/m/Y H:i:s');
}

$aIdiomas = ['ES', 'EN', 'PT'];
$idioma = (isset($_COOKIE['idioma']) && in_array($_COOKIE['idioma'], $aIdiomas)) ? $_COOKIE['idioma'] : 'ES';

// Textos traducidos
$aTextos = [
    'ES' => [
        'bienvenida' => 'Bienvenido al Acceso privado, ',
        'primeraVez' => 'Esta es la primera vez que te conectas.',
        'conexiones' => "Esta es la <strong>{$numConexiones}ª</strong> vez que te conectas.",
        'ultima'     => "Tu última conexión anterior fue el <strong>{$fechaUltimaConexion}</strong>."
    ],
    'EN' => [
        'bienvenida' => 'Welcome to Private Access, ',
        'primeraVez' => 'This is the first time you log in.',
        'conexiones' => "This is your <strong>{$numConexiones}</strong> time logging in.",
        'ultima'     => "Your last login was on <strong>{$fechaUltimaConexion}</strong>."
    ],
    'PT' => [
        'bienvenida' => 'Bem-vindo ao Acesso privado, ',
        'primeraVez' => 'Esta é a primeira vez que você se conecta.',
        'conexiones' => "Esta é a <strong>{$numConexiones}ª</strong> vez que você se conecta.",
        'ultima'     => "Sua última conexão anterior foi em <strong>{$fechaUltimaConexion}</strong>."
    ]
];

require_once $aVistas['layout'];

