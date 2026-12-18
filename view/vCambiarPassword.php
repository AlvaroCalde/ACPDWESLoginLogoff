<div class="container">
    <br>
    <h3>Introduce la Nueva Contraseña</h3>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
        <table class="formularioUsuario">
            <tr>
                <td><label for="contrasena">Contraseña Actual:</label></td>
                <td><input type="password" name="contrasena" id="contrasena" value="<?php echo !empty($_REQUEST["contrasena"]) && empty($aError["contrasena"]) ? htmlspecialchars($_REQUEST["contrasena"]) : ''; ?>"/></td>
                <?php echo !empty($aError["contrasena"]) ? "<td><span style='color:red;'>" . $aError['contrasena'] . "</span></td>" : '<td></td>'; ?>
            </tr>
            <tr>
                <td><label for="nuevacontrasena">Nueva Contraseña:</label></td>
                <td><input type="password" name="nuevacontrasena" id="nuevacontrasena" value="<?php echo !empty($_REQUEST["nuevacontrasena"]) && empty($aError["nuevacontrasena"]) ? htmlspecialchars($_REQUEST["nuevacontrasena"]) : ''; ?>"/></td>
                <?php echo !empty($aError["nuevacontrasena"]) ? "<td><span style='color:red;'>" . $aError['nuevacontrasena'] . "</span></td>" : '<td></td>'; ?>
            </tr>
            <tr>
                <td><label for="segundaContrasena">Reescribir Nueva Contraseña:</label></td>
                <td><input type="password" name="segundaContrasena" id="segundaContrasena" value="<?php echo !empty($_REQUEST["segundaContrasena"]) && empty($aError["nuevacontrasena"]) ? htmlspecialchars($_REQUEST["segundaContrasena"]) : ''; ?>"/></td>
                <td></td>
            </tr>
        </table>
        <br/>
        <input type="submit" name="cambiar" id="cambiar" class="cambiar" value="Cambiar Contraseña"/>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>
        <br/>
    </form>
</div>

