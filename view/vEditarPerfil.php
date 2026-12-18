<div class="container">
    <br>
    <h3>Datos del Usuario </h3>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
        <table class="formularioUsuario">
            <tr>
                <td><label for="usuario" >Usuario:</label></td>
                <td><input type="text" name="usuario" id="usuario" value="<?php echo htmlspecialchars($_SESSION['usuarioACPDWESLoginLogoff']['Codigo']); ?>" readonly/></td>
                <?php echo !empty($aError["usuario"]) ? "<td><span style='color:red;'>" . $aError['usuario'] . "</span></td>" : '<td></td>' ?>
            </tr>
            <tr>
                <td><label for="descripcion" >Descripcion:</label></td>
                <td><input type="text" name="descripcion" id="descripcion" value="<?php echo empty($aError["descripcion"]) ? htmlspecialchars($sDescripcionMostrar) : ''; ?>"/></td>
                <?php echo !empty($aError["descripcion"]) ? "<td><span style='color:red;'>" . $aError['descripcion'] . "</span></td>" : '' ?>
            </tr>
        </table>
        <br/>
        <input type="submit" name="aplicarCambios" id="aplicarCambios" class="aplicarCambios" value="Aplicar Cambios"/>
        <input type="submit" name="cambiarPassword" id="cambiarPassword" class="cambiarPassword" value="Cambiar Contraseña"/>
        <br>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>              
        <input type="submit" name="eliminarCuenta" id="eliminarCuenta" class="eliminarCuenta" value="Eliminar Cuenta"/>
        <br/>
    </form> 
</div>

