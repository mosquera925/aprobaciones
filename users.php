
<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$msg = '';
$err = '';

/* =====================================================
   PROCESAR ACCIONES DE ADMINISTRACIÓN
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = $_POST['action'] ?? '';

    try {

        if ($action === 'create') {

            $n = trim($_POST['nombre'] ?? '');
            $u = trim($_POST['usuario'] ?? '');
            $em = trim($_POST['email'] ?? '');
            $p = (string)($_POST['clave'] ?? '');
            $r = $_POST['rol'] ?? 'operador';

            if (
                $n === '' ||
                !preg_match('/^[a-zA-Z0-9._-]{3,80}$/', $u) ||
                strlen($p) < 14 ||
                !in_array($r, ['admin', 'operador'], true) ||
                ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL))
            ) {
                throw new RuntimeException(
                    'Revise los campos. La contraseña requiere 14 caracteres.'
                );
            }

            db()->prepare(
                'INSERT INTO users
                (username,email,full_name,password_hash,role)
                VALUES(?,?,?,?,?)'
            )->execute([
                $u,
                $em ?: null,
                $n,
                password_hash($p, PASSWORD_DEFAULT),
                $r
            ]);

            $msg = 'Usuario creado correctamente.';

        } elseif ($action === 'toggle') {

            $id = (int)($_POST['id'] ?? 0);

            if ($id === current_user()['id']) {
                throw new RuntimeException(
                    'No puede desactivar su propia cuenta.'
                );
            }

            db()->prepare(
                'UPDATE users SET active = 1-active WHERE id = ?'
            )->execute([$id]);

            $msg = 'Estado actualizado.';

        } elseif ($action === 'role') {

            $id = (int)($_POST['id'] ?? 0);
            $r = $_POST['rol'] ?? '';

            if (!in_array($r, ['admin', 'operador'], true)) {
                throw new RuntimeException('Rol inválido.');
            }

            if (
                $id === current_user()['id'] &&
                $r !== 'admin'
            ) {
                throw new RuntimeException(
                    'No puede quitarse su propio rol de administrador.'
                );
            }

            db()->prepare(
                'UPDATE users SET role = ? WHERE id = ?'
            )->execute([$r, $id]);

            $msg = 'Rol actualizado.';

        } elseif ($action === 'reset') {

            $id = (int)($_POST['id'] ?? 0);
            $p = (string)($_POST['clave'] ?? '');

            if ($id <= 0 || strlen($p) < 14) {
                throw new RuntimeException(
                    'La contraseña debe tener al menos 14 caracteres.'
                );
            }

            db()->prepare(
                'UPDATE users
                 SET password_hash = ?, must_change_password = 1
                 WHERE id = ?'
            )->execute([
                password_hash($p, PASSWORD_DEFAULT),
                $id
            ]);

            $msg = 'Contraseña restablecida; el usuario deberá cambiarla al ingresar.';
        }

    } catch (Throwable $x) {

        $err = $x instanceof RuntimeException
            ? $x->getMessage()
            : 'No se pudo completar la operación. Verifique que usuario y correo sean únicos.';
    }
}

/* =====================================================
   CONSULTAR USUARIOS
===================================================== */

$users = db()->query(
    'SELECT id, username, email, full_name, role, active, created_at
     FROM users
     ORDER BY created_at DESC'
)->fetchAll();

/* =====================================================
   FILTROS DEL HISTORIAL DE ACCESOS
===================================================== */

$filtroUsuario = trim($_GET['usuario'] ?? '');
$filtroEstado = $_GET['estado'] ?? '';

$where = [];
$params = [];

if ($filtroUsuario !== '') {
    $where[] = '(l.username LIKE ? OR u.full_name LIKE ?)';
    $params[] = '%' . $filtroUsuario . '%';
    $params[] = '%' . $filtroUsuario . '%';
}

if (in_array($filtroEstado, ['success', 'failed'], true)) {
    $where[] = 'l.status = ?';
    $params[] = $filtroEstado;
}

$sql = "
    SELECT
        l.id,
        l.username,
        l.ip_address,
        l.user_agent,
        l.status,
        l.created_at,
        u.full_name
    FROM login_logs l
    LEFT JOIN users u ON u.id = l.user_id
";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY l.created_at DESC LIMIT 200';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

/* =====================================================
   ESTADÍSTICAS DE ACCESO
===================================================== */

$stats = db()->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'success') AS exitosos,
        SUM(status = 'failed') AS fallidos
    FROM login_logs
")->fetch();

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Administración de usuarios</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font: 14px Arial, sans-serif;
    background: #f3f7fc;
    color: #24364b;
    margin: 0;
    padding: 24px;
}

.wrap {
    max-width: 1200px;
    margin: auto;
}

h1 {
    color: #0756a5;
}

.panel {
    background: #fff;
    padding: 22px;
    border: 1px solid #d7e2ef;
    border-radius: 10px;
    margin-bottom: 18px;
}

input, select, button {
    padding: 9px;
    border: 1px solid #cbd8e7;
    border-radius: 5px;
}

button {
    background: #0756a5;
    color: #fff;
    border: 0;
    cursor: pointer;
}

button:hover {
    background: #064581;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

td, th {
    text-align: left;
    padding: 10px;
    border-bottom: 1px solid #e3eaf2;
    vertical-align: top;
}

th {
    background: #edf4fb;
    color: #0756a5;
}

form.inline {
    display: inline-flex;
    gap: 5px;
    align-items: center;
}

.ok {
    color: #176b38;
}

.err {
    color: #a22;
}

.muted {
    color: #64748b;
}

.tablewrap {
    overflow-x: auto;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.stat {
    background: #fff;
    border: 1px solid #d7e2ef;
    border-radius: 9px;
    padding: 17px;
}

.stat strong {
    display: block;
    font-size: 25px;
    color: #0756a5;
    margin-top: 8px;
}

.success {
    color: #176b38;
    font-weight: bold;
}

.failed {
    color: #b42318;
    font-weight: bold;
}

.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

.filters input {
    min-width: 200px;
}

.small {
    font-size: 12px;
    overflow-wrap: anywhere;
    max-width: 300px;
}

@media(max-width:700px) {
    body {
        padding: 12px;
    }

    .panel {
        padding: 14px;
    }
}
</style>
</head>

<body>

<div class="wrap">

    <p><a href="/index.php">← Volver al panel</a></p>

    <h1>Administración de usuarios</h1>
    <p class="muted">
        Gestión de cuentas, permisos e historial de accesos.
    </p>

    <?php if ($msg): ?>
        <p class="ok"><?= e($msg) ?></p>
    <?php endif; ?>

    <?php if ($err): ?>
        <p class="err"><?= e($err) ?></p>
    <?php endif; ?>

    <!-- CREAR USUARIO -->

    <section class="panel">

        <h2>Crear usuario</h2>

        <form method="post">

            <input type="hidden" name="csrf"
                   value="<?= e(csrf_token()) ?>">

            <input type="hidden" name="action" value="create">

            <div class="grid">

                <input name="nombre"
                       placeholder="Nombre completo"
                       required>

                <input name="usuario"
                       placeholder="Usuario"
                       pattern="[a-zA-Z0-9._-]{3,80}"
                       required>

                <input name="email"
                       type="email"
                       placeholder="Correo (opcional)">

                <input name="clave"
                       type="password"
                       minlength="14"
                       placeholder="Contraseña (14 caracteres)"
                       required>

                <select name="rol">
                    <option value="operador">Operador</option>
                    <option value="admin">Administrador</option>
                </select>

                <button type="submit">Crear cuenta</button>

            </div>
        </form>

    </section>

    <!-- USUARIOS REGISTRADOS -->

    <section class="panel">

        <h2>Usuarios registrados</h2>

        <div class="tablewrap">

            <table>

                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($users as $u): ?>

                    <tr>

                        <td>
                            <?= e($u['username']) ?><br>
                            <small><?= e($u['email'] ?? '') ?></small>
                        </td>

                        <td><?= e($u['full_name']) ?></td>

                        <td>

                            <form class="inline" method="post">

                                <input type="hidden" name="csrf"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="action"
                                       value="role">

                                <input type="hidden" name="id"
                                       value="<?= (int)$u['id'] ?>">

                                <select name="rol">

                                    <option value="admin"
                                        <?= $u['role'] === 'admin' ? 'selected' : '' ?>>
                                        Admin
                                    </option>

                                    <option value="operador"
                                        <?= $u['role'] === 'operador' ? 'selected' : '' ?>>
                                        Operador
                                    </option>

                                </select>

                                <button type="submit">Guardar</button>

                            </form>

                        </td>

                        <td>
                            <?= $u['active'] ? 'Activo' : 'Inactivo' ?>
                        </td>

                        <td>

                            <form class="inline" method="post">

                                <input type="hidden" name="csrf"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="action"
                                       value="toggle">

                                <input type="hidden" name="id"
                                       value="<?= (int)$u['id'] ?>">

                                <button type="submit">
                                    <?= $u['active'] ? 'Desactivar' : 'Activar' ?>
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>

        </div>

        <p class="muted">
            Roles disponibles: Administrador y Operador.
        </p>

    </section>

    <!-- HISTORIAL DE ACCESOS -->

    <section class="panel">

        <h2>Historial de accesos</h2>

        <p class="muted">
            Registro de inicios de sesión exitosos e intentos fallidos.
            Se muestran los últimos 200 registros.
        </p>

        <!-- ESTADÍSTICAS -->

        <div class="stats">

            <div class="stat">
                Total de registros
                <strong><?= (int)($stats['total'] ?? 0) ?></strong>
            </div>

            <div class="stat">
                Accesos exitosos
                <strong><?= (int)($stats['exitosos'] ?? 0) ?></strong>
            </div>

            <div class="stat">
                Intentos fallidos
                <strong><?= (int)($stats['fallidos'] ?? 0) ?></strong>
            </div>

        </div>

        <!-- FILTROS -->

        <form method="get" class="filters">

            <input
                type="text"
                name="usuario"
                placeholder="Buscar usuario o nombre"
                value="<?= e($filtroUsuario) ?>"
            >

            <select name="estado">

                <option value="">Todos los estados</option>

                <option value="success"
                    <?= $filtroEstado === 'success' ? 'selected' : '' ?>>
                    Exitosos
                </option>

                <option value="failed"
                    <?= $filtroEstado === 'failed' ? 'selected' : '' ?>>
                    Fallidos
                </option>

            </select>

            <button type="submit">Filtrar</button>

            <a href="user.php">Limpiar filtros</a>

        </form>

        <!-- TABLA DE ACCESOS -->

        <div class="tablewrap">

            <table>

                <thead>

                    <tr>
                        <th>Usuario</th>
                        <th>Nombre completo</th>
                        <th>Fecha y hora</th>
                        <th>Dirección IP</th>
                        <th>Estado</th>
                        <th>Navegador</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (!$logs): ?>

                    <tr>
                        <td colspan="6">
                            No se encontraron registros de acceso.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($logs as $log): ?>

                        <tr>

                            <td><?= e($log['username']) ?></td>

                            <td>
                                <?= e($log['full_name'] ?? 'Usuario no registrado') ?>
                            </td>

                            <td>
                                <?= e($log['created_at']) ?>
                            </td>

                            <td>
                                <?= e($log['ip_address'] ?? 'No disponible') ?>
                            </td>

                            <td>

                                <?php if ($log['status'] === 'success'): ?>

                                    <span class="success">
                                        Exitoso
                                    </span>

                                <?php else: ?>

                                    <span class="failed">
                                        Fallido
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td class="small">
                                <?= e($log['user_agent'] ?? 'No disponible') ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

</body>
</html>
