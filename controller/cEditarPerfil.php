<?php
/*
 * @author: Álvaro Calderón Pérez
 * @since: 18/12/2026
 * Controlador de la página Editar Perfil (sin modelo).
 */

if (!isset($_SESSION['usuarioACPDWESLoginLogoff'])) {$_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['cancelar'])) {$_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];$_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['cambiarPassword'])) {$_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];$_SESSION['paginaEnCurso'] = 'cambiarPassword';
    header('Location: indexLoginLogoff.php');
    exit;
}

if (isset($_REQUEST['eliminarCuenta'])) {$_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];$_SESSION['paginaEnCurso'] = 'borrarCuenta';
    header('Location: indexLoginLogoff.php');
    exit;
}

$aError = [
    'usuario'     => '',
    'descripcion' => ''
];

$sDescripcionMostrar = empty($_REQUEST['descripcion'])
    ? $_SESSION['usuarioACPDWESLoginLogoff']['Descripcion']
    : $_REQUEST['descripcion'];

if (isset($_REQUEST['aplicarCambios'])) {$entradaOK = true;
    $nuevaDescripcion = trim($_REQUEST['descripcion'] ?? '');

    // Validación temporal sin librería/modelo (rango 1-100 como en tu original)
    if ($nuevaDescripcion === '') {$aError['descripcion'] = 'La descripción no puede estar vacía.';
    } elseif (mb_strlen($nuevaDescripcion) > 100) {$aError['descripcion'] = 'La descripción no puede superar los 100 caracteres.';
    }

    foreach ($aError as$value) {
        if (!empty($value)) {$entradaOK = false;
        }
    }

    if ($entradaOK) {
        $_SESSION['usuarioACPDWESLoginLogoff']['Descripcion'] =$nuevaDescripcion;
        $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];$_SESSION['paginaEnCurso'] = 'inicioPrivado';
        header('Location: indexLoginLogoff.php');
        exit;
    }
}

require_once $aVistas['layout'];

