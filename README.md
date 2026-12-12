# Centro de Gestión — PHP + MySQL

Aplicación web con inicio de sesión real, contraseñas cifradas, sesiones PHP y administración de usuarios por roles. Se conserva la interfaz y los módulos originales (Carta de preaprobación, SCORE 360, Simulador y Documento de entrega).

## Requisitos
- PHP 8.1 o superior con extensiones `pdo_mysql`, `mbstring` (recomendada) y `openssl`.
- MySQL 5.7+ o MariaDB compatible.
- Apache con `mod_rewrite`/`.htaccess` habilitado (o servidor configurado para proteger `config/`).

## Instalación local / hosting
1. Crea una base de datos MySQL y un usuario con permisos sobre ella.
2. Importa `database/schema.sql` desde phpMyAdmin.
3. Copia `config/database.example.php` como `config/database.php` y completa host, nombre, usuario y contraseña. **No subas `config/database.php` a GitHub.**
4. Sube los archivos al directorio público del hosting, conservando las carpetas.
5. Abre `/setup.php` por HTTPS y crea el primer administrador con una contraseña de al menos 14 caracteres. El asistente queda bloqueado automáticamente después de crear el primer administrador.
6. Inicia sesión en `/login.php`. El administrador podrá crear usuarios y asignar roles desde «Administrar usuarios».
7. Cuando confirmes que todo funciona, elimina `setup.php` del servidor.

## Roles
- `admin`: acceso completo y administración de cuentas.
- `operador`: acceso a los módulos de trabajo.

La restricción de administración de usuarios se valida en el servidor. Los módulos de cálculo/documentos conservan su lógica original de navegador; los historiales que el código original guarda en `localStorage` siguen siendo locales a cada navegador y **todavía no se sincronizan en MySQL**. Los roles actuales son administrador y operador; la modalidad de solo lectura requiere adaptar y validar cada formulario de los módulos antes de habilitarla.

## Seguridad antes de publicar
- Nunca publiques `config/database.php`, volcados SQL con datos reales, archivos `.env`, contraseñas, claves ni datos de clientes.
- Usa HTTPS. Cambia credenciales si alguna vez fueron incluidas en un ZIP o repositorio público.
- `setup.php` debe borrarse del hosting después de crear el administrador.
- Configura copias de seguridad de MySQL en el proveedor.
- El repositorio público contiene solo código de aplicación y una plantilla de configuración.

## Publicación
GitHub almacena el código, pero GitHub Pages no ejecuta PHP. Para desplegar esta versión necesitas un hosting PHP + MySQL (por ejemplo InfinityFree, sujeto a límites y disponibilidad del plan gratuito).
