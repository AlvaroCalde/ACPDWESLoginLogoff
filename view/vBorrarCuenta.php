<div class="container">

    <h3>Confirmación </h3>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
        <h4>
            Estas seguro que quieres eliminar la cuenta 
            <span><?php echo htmlspecialchars($_SESSION['usuarioACPDWESLoginLogoff']['Codigo']) . ' (' . htmlspecialchars($_SESSION['usuarioACPDWESLoginLogoff']['Descripcion']) . ') '; ?></span>
            permanentemente?
        </h4>
        <br/>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>
        <input type="submit" name="eliminar" id="eliminar" value="Eliminar"/>
        <br/>
    </form> 

</div>

