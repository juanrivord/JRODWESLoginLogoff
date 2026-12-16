<!-- Formulario para volver al inicio privado -->
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST" name="formulario" class="volver" novalidate>
    <input type="submit" name="btnVolver" id="volver" value="Volver"/>
</form>

<!-- Recorrido de todas las superglobales con foreach -->
<h2>Recorrido de variables Superglobales</h2>

<?php // $nombreSuperglobal es el nombre de la variable y $arraySuperglobal su contenido ?>
<?php foreach ($aSuperglobales as $nombreSuperglobal => $arraySuperglobal) { ?>
    <h3>Contenido de <?php echo $nombreSuperglobal ?></h3>

    <?php if (!empty($arraySuperglobal)) { ?>
        <table class="tabla-superglobales">
            <tr><th>Clave</th><th>Contenido</th></tr>

            <?php // $nombre es la clave y $contenido su valor ?>
            <?php foreach ($arraySuperglobal as $nombre => $contenido) { ?>
                <tr> 
                    <td style="width: 20%;"><strong><?php echo htmlspecialchars($nombre) // Esto hace que si crea un HTML, no rompa el flujo del HTML actual
                    ?></strong></td>
                    <?php if (is_array($contenido)) { ?>
                        <td><pre><?php echo htmlspecialchars(print_r($contenido, true)) // Si es un array imprimimos el contenido con print_r
                        
                        ?></pre></td>
                    <?php } else { ?>
                        <td><?php echo htmlspecialchars((string)$contenido) // Si solo es texto, se hace un casting a string para poder pasarlo por el HTML
                        ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <div class="vacio">La variable <?php echo $nombreSuperglobal ?> está vacía en este momento.</div>
    <?php } ?>
<?php } ?>

<!-- phpinfo: el controlador ya ha extraido solo el contenido del body -->
<h2>Informacion de phpinfo</h2>
<p>Mediante la función <code>phpinfo()</code> se obtiene informacion detallada sobre la configuracion actual de PHP en el servidor.</p>
<div class="contenedor-phpinfo"><?php echo $phpinfo ?></div>
