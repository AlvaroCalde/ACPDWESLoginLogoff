<h1><?php echo $aTextos[$idioma]['bienvenida'] . htmlspecialchars($descUsuario); ?></h1>

<?php
    if ($numConexiones == 1) {
        echo "<p style='font-size: 1.2em;'>" . $aTextos[$idioma]['primeraVez'] . "</p>";
    } else {
        echo "<p style='font-size: 1.2em;'>" . $aTextos[$idioma]['conexiones'] . "</p>";
        echo "<p>" . $aTextos[$idioma]['ultima'] . "</p>";
    }
?>
<br>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <input type="submit" name="detalles" id="detalles" value="Detalles"/>  
    <input type="submit" name="editar" id="editar" value="Editar perfil"/>
    <input type="submit" name="cerrar" id="cerrar" value="Cerrar Sesion"/>
</form>

