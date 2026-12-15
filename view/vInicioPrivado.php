<p>Bienvenido, <strong><?php echo $_SESSION['usuarioTemporal']; ?></strong> (modo temporal sin BD).</p>

<form action="indexLoginLogoff.php" method="post">
    <button type="submit" name="salir" value="salir">Cerrar Sesión</button>
</form>

