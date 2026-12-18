<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DWES. Juan Rivera Ordoñez</title>
    <link rel="stylesheet" href="./webroot/css/style.css">
    <script src="./webroot/script/script.js" defer></script>
    <style>
        
    </style>

</head>

<body>
    <header id="inicio">
        <h1>Proyecto Login Logoff</h1>

        <?php require_once $aVistas[$_SESSION['paginaEnCurso']]; // Vista de la pagina que toque ?>

    </main>
    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <a href="https://github.com/juanrivord/JRODWESLoginLogoff" target="_blank"><img
                    src="./webroot/images/github.png" alt="Imagen de github"></a>
        </address>
    </footer>
</body>

</html>