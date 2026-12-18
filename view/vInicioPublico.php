
<!-- Selector de idioma: la bandera del idioma actual se marca con la clase "activo" -->
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" class="idiomas">
            <button type="submit" name="idioma" value="es/ES" class="<?php echo $idioma === 'es/ES' ? 'activo' : '' ?>"><img src="./webroot/images/ES.png"
                    alt="imagen bandera españa" /></button>
            <button type="submit" name="idioma" value="en/GB" class="<?php echo $idioma === 'en/GB' ? 'activo' : '' ?>"><img src="./webroot/images/GB.png"
                    alt="imagen bandera reino unido" /></button>
            <button type="submit" name="idioma" value="pt/PT" class="<?php echo $idioma === 'pt/PT' ? 'activo' : '' ?>"><img src="./webroot/images/PT.png"
                    alt="imagen bandera portugal" /></button>
        </form>
 <h2>Inicio Publico</h2>
    </header>
<main>
    <!-- Botones de acceso a la aplicacion -->
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" name="formulario" novalidate>
            <button name="btnLogin" class="btn btn-login"><span>Iniciar Sesion</span></button>
            <button name="btnSignIn" class="btn btn-signin"><span>Registrarse</span></button>
        </form>

        <img src="./webroot/images/modelo.png" alt="modelo de datos">