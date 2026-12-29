# FEDE BANKING

Réplica de la pantalla de acceso de FEDE BANKING con panel de administración para seguir el flujo en vivo.

## Flujo

1. Aviso inicial; al aceptar aparece el acceso.
2. Personas o Empresas, usuario y continuar.
3. Verificación con contador interno de 40 segundos.
4. Contraseña.
5. Código de validación por SMS o correo.
6. Cierre.

## Panel

En `/panel`, protegido con clave. Permite pedir clave, marcarla buena o mala, pedir código, marcarlo, relogin, finalizar, bloquear y borrar. Suena una sirena cuando entra una captura nueva.

## Variable

`ADMIN_PASS` — clave del panel, por defecto `Fede2026$kQ7!v`.

## Despliegue

Sirve en Railway y en Render. Builder Dockerfile, health check en `/salud.php` y volumen en `/var/www/html/datos` para conservar la base.

## Estructura

`index.html`, `verificacion.html`, `clave.html`, `otp.html`, `final.html`, `api.php`, `db.php`, `guard.php`, `panel.php`, `salud.php`, `css/`, `js/`, `img/`.