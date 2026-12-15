<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Indice general de la asignatura">
    <meta name="author" content="Álvaro Calderón Pérez">
    <title>Login/Logoff Álvaro Calderón Pérez</title>
    <link rel="stylesheet" href="./webroot/css/estilos.css">
    <!<!-- si la página en la que estoy es el login aplico unos estilos en específico -->
    <?php if ($_SESSION['paginaEnCurso'] === 'login'): ?>
        <link rel="stylesheet" href="./webroot/css/estilosLog.css">
    <?php endif; ?>
        <?php if ($_SESSION['paginaEnCurso'] === 'inicioPrivado'): ?>
        <link rel="stylesheet" href="./webroot/css/estilosPriv.css">
    <?php endif; ?>
</head>
<body>
    <nav>
        <img src="./webroot/images/logo.png" alt="logo">                                                                                          
        <h2><?php echo ($_SESSION['paginaEnCurso'] === 'inicioPublico') ? 'Inicio público' : ucfirst($_SESSION['paginaEnCurso']);//convierte en mayúscula la primera letra del texto guardado en la variable?></h2>
        
        <?php if ($_SESSION['paginaEnCurso'] === 'inicioPublico'): ?>
            <form class="lenguaje" action="indexLoginLogoff.php" method="post">
                <button type="submit" name="lenguaje" value="ES" title="Español" class="bandera <?php echo ($idiomaActual == 'ES') ? 'bandera--activa' : ''; ?>">
                    <img src="./webroot/images/ES.png" alt="Español">
                </button>

                <button type="submit" name="lenguaje" value="EN" title="English" class="bandera <?php echo ($idiomaActual == 'EN') ? 'bandera--activa' : ''; ?>">
                    <img src="./webroot/images/UK.png" alt="English">
                </button>

                <button type="submit" name="lenguaje" value="PT" title="Português" class="bandera <?php echo ($idiomaActual == 'PT') ? 'bandera--activa' : ''; ?>">
                    <img src="./webroot/images/PT.webp" alt="Portugues">
                </button>
            </form>
        <?php endif; ?>
    </nav>

    <main>
        <?php require_once $aVistas[$_SESSION['paginaEnCurso']]; ?>
    </main>

    <footer>
        <div>
            <a href="https://github.com/AlvaroCalde/ACPDWESLoginLogoff/tree/developerACP" target="_blank">
                <img src="./webroot/images/github.png" alt="enlace a github">
            </a>
            <a href="/">Álvaro Calderón Pérez</a>
        </div>
    </footer>
</body>
</html>

