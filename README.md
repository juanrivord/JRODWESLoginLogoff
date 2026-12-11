# Login Logoff

Aplicación web en PHP con inicio y cierre de sesión, hecha para el Tema 6 de Desarrollo Web en Entorno Servidor (DWES) en el I.E.S. Los Sauces.

**Autor:** Juan Rivera Ordóñez · **Última actualización:** 11/12/2026

## Dirección del proyecto

El objetivo es pasar la aplicación Login Logoff del Tema 5, hecha con páginas PHP independientes, a una aplicación **multicapa (MVC) y orientada a objetos**.

Ahora mismo están separados los controladores y las vistas, y funciona el recorrido principal: inicio público → login → inicio privado. La capa de modelo todavía no está hecha: el acceso a la base de datos está dentro del controlador del login.

Este es el mapa de navegación al que se quiere llegar:

![Mapa de navegación de la aplicación](webroot/images/modelo.png)

### Estado

- [x] Estructura básica: controlador principal, controladores, vistas y layout
- [x] Inicio público, con selector de idioma guardado en una cookie
- [x] Login con validación y comprobación en la base de datos
- [x] Inicio privado, solo accesible con la sesión iniciada
- [ ] Cerrar sesión: vuelve al inicio público, pero falta eliminar los datos de la sesión
- [ ] Capa de modelo con clases (usuario y acceso a la base de datos)
- [ ] Registro
- [ ] Detalle
- [ ] Mi cuenta: editar perfil, cambiar contraseña y borrar cuenta
- [ ] Mantenimiento de departamentos (al principio, página de «en construcción»)
- [ ] Página de error
- [ ] Traducción de los textos según el idioma elegido

## Tecnologías

- PHP con PDO
- MariaDB
- Apache con PHP-FPM
- HTML, CSS y JavaScript

## Estructura de carpetas

```text
JRODWESLoginLogoff/
├── indexLoginLogoff.php   Controlador principal, punto de entrada de la aplicación
├── .htaccess              Páginas de error y configuración de Apache
├── config/                Rutas de controladores y vistas, y conexión a la base de datos
├── controller/            Un controlador por página (cLogin.php, cInicioPublico.php...)
├── core/                  Librería de validación de formularios
├── model/                 Clases del modelo (pendiente)
├── scriptDB/              Scripts SQL de creación, carga inicial y borrado
├── view/                  Layout común y una vista por página (vLogin.php...)
└── webroot/               Recursos públicos: css, images, script y error
```

Las carpetas `api`, `doc`, `errors`, `model` y `tmp` están vacías por ahora. Git no guarda carpetas vacías, así que no aparecen al clonar el repositorio.

## Cómo está programado

### Un único punto de entrada

Todas las peticiones pasan por `indexLoginLogoff.php`. La página que se muestra no depende de la URL, sino de la variable de sesión `$_SESSION['paginaEnCurso']`:

1. El index carga `config/configAPP.php` e inicia la sesión.
2. Si todavía no hay página en curso, empieza en `inicioPublico`.
3. Carga el controlador de esa página, que busca en el array `$aControladores`.
4. El controlador trata los botones y los formularios, y prepara los datos.
5. El controlador carga `view/Layout.php`, que incluye dentro la vista de la página en curso (array `$aVistas`).

Para cambiar de página, el controlador modifica la página en curso y recarga el index:

```php
$_SESSION['paginaEnCurso'] = 'login';
header('Location: ' . $_SERVER['PHP_SELF']);
exit;
```

### Capas

| Capa | Carpeta | Qué hace |
|---|---|---|
| Controlador | `controller/` | Recoge lo que envía el usuario, valida y decide qué página toca |
| Vista | `view/` | Muestra el HTML con los datos que prepara el controlador |
| Modelo | `model/` | Pendiente: tendrá las clases y el acceso a la base de datos |

### Login

1. Se validan el usuario y la contraseña con la librería de `core/`.
2. Se busca el usuario con una consulta preparada. La contraseña se guarda como SHA-256 de usuario + contraseña.
3. Si existe, se actualizan su número de conexiones y su última conexión, se guardan sus datos en la sesión y se pasa al inicio privado.
4. Si no existe, se vuelve a mostrar el formulario con un mensaje de error.

### Base de datos

| Tabla | Contenido |
|---|---|
| `T01_Usuario` | Usuarios, perfil (`usuario` o `administrador`) y datos de conexión |
| `T02_Departamento` | Departamentos (aún no se usa en la aplicación) |

### Añadir una página nueva

1. Crear el controlador `controller/cNombre.php` y la vista `view/vNombre.php`.
2. Añadir las dos rutas en `config/configAPP.php`, con la misma clave en `$aControladores` y `$aVistas`.
3. En el controlador, definir `$idioma` (lo usa el layout) y terminar con `require_once $aVistas['layout'];`.
4. Para ir a ella, poner esa clave en `$_SESSION['paginaEnCurso']` y recargar.

### Nombres

- `c` para los controladores y `v` para las vistas: `cLogin.php`, `vLogin.php`
- `$a` para los arrays: `$aError`, `$aVistas`
- `btn` para los botones de navegación: `btnLogin`, `btnCerrarSesion`
- `T01_`, `T02_` para las tablas y sus columnas

## Puesta en marcha

1. Copiar el proyecto en el servidor web.
2. Crear la base de datos con los scripts de `scriptDB/`:
   - **Desarrollo:** `CreaDBJRODWESLoginLogoff.sql` y después `CargaInicialDBJRODWESLoginLogoff.sql`.
   - **Explotación:** `CreaDBJRODWESLoginLogoffExplotacion.sql`, que crea las tablas y carga los datos en una base de datos que ya existe.
3. En `config/configDBPDO.php`, dejar sin comentar solo el bloque de conexión del entorno que se use.
4. Ajustar las rutas de las páginas de error en `.htaccess` si el proyecto no está en la raíz del servidor.
5. Abrir `indexLoginLogoff.php` en el navegador.

Para empezar de cero, `BorraDBJRODWESLoginLogoff.sql` elimina la base de datos y su usuario.
