<!-- Formulario de acceso a la aplicacion por inicio de sesion -->
 <h2>Mi Cuenta</h2>
    </header>
<main>
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" name="formulario" novalidate>

    <label for="usuario">Usuario:</label>
    <input type="text" id="usuario" class="inputBloqueado" value="<?php echo $aUsuario['T01_CodUsuario'] ?? ''; ?>"
        readonly>

    <br>

    <label for="descUsuario">Nombre y Apellidos:</label>
    <input type="text" id="descUsuario" name="descUsuario"
        value="<?php echo $_REQUEST['descUsuario'] ?? $aUsuario['T01_DescUsuario'] ?? ''; ?>">
    <span style="color:red;"><?php echo $aError['descripcion'] ?? ''; ?></span>

    <br>

    <label for="perfil">Tipo de usuario:</label>
    <input type="text" id="perfil" class="inputBloqueado" value="<?php echo $aUsuario['T01_Perfil'] ?? ''; ?>" readonly>

    <br>

    <input type="submit" name="btnAplicar" class="btn btn-login" value="Aplicar Cambios" />
    <input type="submit" name="btnCambiarPassword" class="btn btn-codigo" value="Cambiar Contraseña" />
    <input type="submit" name="btnCancelar" class="btn btn-cancelar" value="Cancelar" />

    <hr>

    <input type="submit" name="btnEliminarCuenta" class="btn btn-cancelar" value="Eliminar Cuenta" />

</form>