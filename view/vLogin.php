<form action="indexLoginLogoff.php" method="post">
    <fieldset>
        <legend>Iniciar Sesión</legend>

        <div>
            <label for="codUsuario">Usuario:</label>
            <input type="text" name="codUsuario" id="codUsuario" value="<?php echo htmlspecialchars($_REQUEST['codUsuario'] ?? ''); ?>">
            <?php if (!empty($aErrores['codUsuario'])): ?>
                <span class="error"><?php echo $aErrores['codUsuario']; ?></span>
            <?php endif; ?>
        </div>

        <div>
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password">
            <?php if (!empty($aErrores['password'])): ?>
                <span class="error"><?php echo $aErrores['password']; ?></span>
            <?php endif; ?>
        </div>

        <div>
            <button type="submit" name="entrar" value="entrar">Entrar</button>
            <button type="submit" name="cancelar" value="cancelar">Cancelar</button>
        </div>

        <div>
            <p>¿Aún no tienes cuenta?</p>
            <button type="submit" name="registro" value="registro">Registrarse</button>
        </div>
    </fieldset>
</form>

