<div class="ejercicio">
    <div style="margin-bottom: 20px;">
        <a href="indexLoginLogoff.php?volver=1" style="padding: 10px; background-color: #333; color: white; text-decoration: none; border-radius: 5px;">Volver a Inicio Privado</a>
    </div>

    <?php
        echo "<h3>Contenido de \$_SESSION:</h3>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";

        echo "<h3>Contenido de \$_COOKIE:</h3>";
        echo "<pre>";
        print_r($_COOKIE);
        echo "</pre>";

        echo "<h3>Contenido de \$_SERVER:</h3>";
        echo "<pre>";
        print_r($_SERVER);
        echo "</pre>";

        echo "<h3>Resto de variables globales:</h3>";
        echo "<pre>";
        $resto_globals = $GLOBALS;

        unset($resto_globals['_SESSION']);
        unset($resto_globals['_COOKIE']);
        unset($resto_globals['_SERVER']);
        unset($resto_globals['GLOBALS']); 

        print_r($resto_globals);
        echo "</pre>";
        
        echo "<br>";
        echo "<br>";
        
        phpinfo(); 
    ?>
</div>

