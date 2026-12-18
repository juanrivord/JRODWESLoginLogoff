<!-- Botones de navegacion del area privada -->
 <h2>Inicio Privado</h2>
    </header>
<main>
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" name="formulario" novalidate>

    <input type="submit" name="btnDetalle" class="btn" value="Detalles"/>
    <input type="submit" name="btnDepartamentos" class="btn" value="Departamentos"/>
    <input type="submit" name="btnEditarPerfil" class="btn btn-login" value="Editar Perfil"/>
    <input type="submit" name="btnCerrarSesion" class="btn btn-cancelar" value="Cerrar Sesion"/>

</form>