<!-- Cargado en el main del layout.php -->

<!-- Botones de acceso a la aplicacion -->
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" name="formulario" novalidate>
            <button name="btnLogin" class="btn btn-login"><span>Iniciar Sesion</span></button>
            <button name="btnSignIn" class="btn btn-signin"><span>Registrarse</span></button>
        </form>

        <img src="./webroot/images/modelo.png" alt="modelo de datos">