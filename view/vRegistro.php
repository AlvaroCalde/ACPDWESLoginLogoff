<div class="container">

    <h3>Registrate </h3>
    <!-- Seguridad XSS añadida -->
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
        <table class="formularioUsuario">
            <tr>
                <td><label for="usuario">Usuario:</label></td>
                <td><input type="text" name="usuario" id="usuario" value="<?php echo !empty($_REQUEST["usuario"]) && empty($aError["usuario"]) ? htmlspecialchars($_REQUEST["usuario"]) : '' ?>" /></td>
                <?php echo !empty($aError["usuario"]) ? "<td><span style='color:red;'>" . $aError['usuario'] . "</span></td>" : '<td></td>' ?>
            </tr>
            <tr>
                <td><label for="contrasena">Contraseña:</label></td>
                <td><input type="password" name="contrasena" id="contrasena" value="<?php echo !empty($_REQUEST["contrasena"]) && empty($aError["contrasena"]) ? htmlspecialchars($_REQUEST["contrasena"]) : '' ?>" /></td>
                <?php echo !empty($aError["contrasena"]) ? "<td><span style='color:red;'>" . $aError['contrasena'] . "</span></td>" : '' ?>
            </tr>
            <tr>
                <td><label for="segundaContrasena">Vuelve a introducir la contraseña:</label></td>
                <td><input type="password" name="segundaContrasena" id="segundaContrasena" value="<?php echo !empty($_REQUEST["segundaContrasena"]) && empty($aError["contrasena"]) ? htmlspecialchars($_REQUEST["segundaContrasena"]) : '' ?>" /></td>
            </tr>
            <tr>
                <td><label for="contrasena">Descripcion:</label></td>
                <td><input type="text" name="descripcion" id="descripcion" value="<?php echo !empty($_REQUEST["descripcion"]) ? htmlspecialchars($_REQUEST["descripcion"]) : '' ?>" /></td>
                <?php echo !empty($aError["descripcion"]) ? "<td><span style='color:red;'>" . $aError['descripcion'] . "</span></td>" : '' ?>
            </tr>
        </table>
        <br />
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar" />
        <input type="submit" name="crearUsuario" id="crearUsuario" value="Crear Usuario" />
        <br />
    </form>

</div>

