
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| CONFIGURACIÓN DE SESIONES
|--------------------------------------------------------------------------
*/

if (session_status() !== PHP_SESSION_ACTIVE) {

    $https = (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| CABECERAS DE SEGURIDAD
|--------------------------------------------------------------------------
*/

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

/*
|--------------------------------------------------------------------------
| CONEXIÓN A BASE DE DATOS MYSQL
|--------------------------------------------------------------------------
*/

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $file = __DIR__ . '/../config/database.php';

    if (!is_file($file)) {
        http_response_code(503);
        exit('Falta configurar config/database.php. Revise README.md.');
    }

    $c = require $file;

    $dsn = 'mysql:host=' . $c['host'] .
           ';dbname=' . $c['name'] .
           ';charset=' . ($c['charset'] ?? 'utf8mb4');

    $pdo = new PDO(
        $dsn,
        $c['user'],
        $c['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    return $pdo;
}

/*
|--------------------------------------------------------------------------
| ESCAPAR SALIDAS HTML
|--------------------------------------------------------------------------
*/

function e(?string $v): string
{
    return htmlspecialchars(
        (string)$v,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/*
|--------------------------------------------------------------------------
| PROTECCIÓN CSRF
|--------------------------------------------------------------------------
*/

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    $sessionToken = $_SESSION['csrf'] ?? '';
    $postToken = $_POST['csrf'] ?? '';

    if (
        !is_string($sessionToken) ||
        !is_string($postToken) ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $postToken)
    ) {
        http_response_code(419);
        exit('Solicitud expirada. Recargue la página e inténtelo nuevamente.');
    }
}

/*
|--------------------------------------------------------------------------
| USUARIO ACTUAL
|--------------------------------------------------------------------------
*/

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/*
|--------------------------------------------------------------------------
| CONTROL DE ACCESO
|--------------------------------------------------------------------------
*/

function require_login(): void
{
    if (!current_user()) {
        header('Location: /login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();

    if ((current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('No tiene permisos para administrar usuarios.');
    }
}

/*
|--------------------------------------------------------------------------
| INICIAR SESIÓN DE USUARIO
|--------------------------------------------------------------------------
*/

function login_user(array $u): void
{
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => (int)$u['id'],
        'username' => $u['username'],
        'full_name' => $u['full_name'],
        'role' => $u['role']
    ];
}

/*
|--------------------------------------------------------------------------
| REGISTRO DE ACCESOS
|--------------------------------------------------------------------------
| Registra accesos exitosos y fallidos.
| Nunca almacena contraseñas.
|--------------------------------------------------------------------------
*/

function register_login_attempt(
    string $username,
    string $status,
    ?int $userId = null
): void {

    if (!in_array($status, ['success', 'failed'], true)) {
        throw new InvalidArgumentException('Estado de acceso inválido.');
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

    if (
        $ip !== null &&
        filter_var($ip, FILTER_VALIDATE_IP) === false
    ) {
        $ip = null;
    }

    // Limitar longitud sin depender de mbstring.
    $username = substr($username, 0, 190);

    $userAgent = $userAgent !== null
        ? substr($userAgent, 0, 500)
        : null;

    $stmt = db()->prepare(
        'INSERT INTO login_logs
        (user_id, username, ip_address, user_agent, status)
        VALUES (:user_id, :username, :ip, :agent, :status)'
    );

    $stmt->execute([
        'user_id' => $userId,
        'username' => $username,
        'ip' => $ip,
        'agent' => $userAgent,
        'status' => $status
    ]);
}

/*
|--------------------------------------------------------------------------
| CERRAR SESIÓN
|--------------------------------------------------------------------------
*/

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $p = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $p['path'],
            $p['domain'] ?? '',
            $p['secure'],
            $p['httponly']
        );
    }

    session_destroy();
}
