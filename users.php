<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$msg = '';
$err = '';
$self = $_SERVER['SCRIPT_NAME'] ?? 'users.php';

function admin_user_find(int $id): ?array {
    $q = db()->prepare('SELECT id, username, email, full_name, role, active FROM users WHERE id = ? LIMIT 1');
    $q->execute([$id]);
    $r = $q->fetch();
    return $r ?: null;
}
function admin_count_active(): int {
    return (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1")->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $name = trim((string)($_POST['nombre'] ?? ''));
            $username = trim((string)($_POST['usuario'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['clave'] ?? '');
            $role = (string)($_POST['rol'] ?? 'operador');
            if ($name === '' || !preg_match('/^[a-zA-Z0-9._-]{3,80}$/', $username)) throw new RuntimeException('Ingrese un nombre y un usuario válido (3 a 80 caracteres, sin espacios).');
            if (strlen($password) < 8) throw new RuntimeException('La contraseña debe tener al menos 8 caracteres.');
            if (!in_array($role, ['admin','operador'], true)) throw new RuntimeException('Seleccione un rol válido.');
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('El correo electrónico no es válido.');
            $q = db()->prepare('INSERT INTO users (username,email,full_name,password_hash,role,active,must_change_password) VALUES (?,?,?,?,?,1,0)');
            $q->execute([$username, $email !== '' ? $email : null, $name, password_hash($password, PASSWORD_DEFAULT), $role]);
            $msg = 'Usuario agregado correctamente.';
        } elseif ($action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $old = admin_user_find($id);
            if (!$old) throw new RuntimeException('No se encontró el usuario que intenta modificar.');
            $name = trim((string)($_POST['nombre'] ?? ''));
            $username = trim((string)($_POST['usuario'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $role = (string)($_POST['rol'] ?? '');
            if ($name === '' || !preg_match('/^[a-zA-Z0-9._-]{3,80}$/', $username)) throw new RuntimeException('Ingrese un nombre y un usuario válido.');
            if (!in_array($role, ['admin','operador'], true)) throw new RuntimeException('Seleccione un rol válido.');
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('El correo electrónico no es válido.');
            if ($id === (int)current_user()['id'] && $role !== 'admin') throw new RuntimeException('No puede quitarse su propio rol de administrador.');
            if ($old['role'] === 'admin' && (int)$old['active'] === 1 && $role !== 'admin' && admin_count_active() <= 1) throw new RuntimeException('No puede quitar el rol al último administrador activo.');
            $q = db()->prepare('UPDATE users SET username=?, email=?, full_name=?, role=? WHERE id=?');
            $q->execute([$username, $email !== '' ? $email : null, $name, $role, $id]);
            if ($id === (int)current_user()['id']) {
                $_SESSION['user']['username'] = $username;
                $_SESSION['user']['full_name'] = $name;
            }
            $msg = 'Cambios guardados correctamente.';
        } elseif ($action === 'toggle') {
            $id = (int)($_POST['id'] ?? 0);
            $u = admin_user_find($id);
            if (!$u) throw new RuntimeException('No se encontró el usuario.');
            if ($id === (int)current_user()['id']) throw new RuntimeException('No puede desactivar su propia cuenta.');
            if ((int)$u['active'] === 1 && $u['role'] === 'admin' && admin_count_active() <= 1) throw new RuntimeException('No puede desactivar al último administrador activo.');
            db()->prepare('UPDATE users SET active = ? WHERE id = ?')->execute([(int)!((int)$u['active']), $id]);
            $msg = ((int)$u['active'] === 1) ? 'Usuario desactivado.' : 'Usuario activado.';
        } elseif ($action === 'reset') {
            $id = (int)($_POST['id'] ?? 0);
            if (!admin_user_find($id)) throw new RuntimeException('No se encontró el usuario.');
            $password = (string)($_POST['clave'] ?? '');
            if (strlen($password) < 8) throw new RuntimeException('La nueva contraseña debe tener al menos 8 caracteres.');
            db()->prepare('UPDATE users SET password_hash=?, must_change_password=1 WHERE id=?')->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
            $msg = 'Contraseña restablecida correctamente.';
        } else {
            throw new RuntimeException('No se reconoció la operación solicitada. Recargue la página.');
        }
    } catch (Throwable $ex) {
        if ($ex instanceof PDOException) {
            error_log('Administración de usuarios: ' . $ex->getMessage());
            $code = (string)$ex->getCode();
            if ($code === '23000') $err = 'No se pudo guardar: el usuario o correo ya está registrado.';
            else $err = 'Error de base de datos al guardar. Revise que la tabla users tenga las columnas del archivo database/schema.sql y que el usuario MySQL tenga permisos INSERT y UPDATE.';
        } else {
            $err = $ex->getMessage();
        }
    }
}

try {
    $users = db()->query('SELECT id, username, email, full_name, role, active, created_at FROM users ORDER BY created_at DESC')->fetchAll();
} catch (Throwable $ex) {
    http_response_code(500);
    exit('No se pudo leer la tabla users. Verifique la conexión MySQL y ejecute database/schema.sql.');
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administrar usuarios</title>
<style>
*{box-sizing:border-box}body{margin:0;padding:22px;background:#f3f7fc;color:#24364b;font:14px/1.45 Arial,sans-serif}.wrap{max-width:1200px;margin:auto}.panel{background:#fff;border:1px solid #d7e2ef;border-radius:10px;padding:20px;margin:18px 0}.muted{color:#64748b}.notice{padding:12px 14px;border-radius:7px;margin:12px 0}.ok{background:#e8f6ed;color:#176b38}.err{background:#fff0f0;color:#a22}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:9px}input,select,button{font:inherit;padding:10px;border:1px solid #cbd8e7;border-radius:6px;min-width:0}input:focus,select:focus{outline:2px solid #9bc8f1}button{background:#0756a5;color:#fff;border:0;cursor:pointer;font-weight:600}button:hover{background:#063d79}.danger{background:#a83232}.secondary{background:#526579}.tablewrap{overflow-x:auto}table{border-collapse:collapse;width:100%;min-width:900px}th,td{text-align:left;padding:11px 9px;border-bottom:1px solid #e3eaf2;vertical-align:top}th{background:#f7f9fc}.edit{display:grid;grid-template-columns:repeat(4,minmax(120px,1fr));gap:7px}.actions{display:flex;flex-wrap:wrap;gap:7px}.actions form{display:flex;gap:5px;align-items:center}.actions button{white-space:nowrap}@media(max-width:700px){body{padding:12px}.panel{padding:14px}.edit{grid-template-columns:1fr 1fr}}
</style></head><body><main class="wrap">
<a href="index.php">← Volver al panel</a><h1>Administración de usuarios</h1><p class="muted">Agregue cuentas, modifique sus datos y administre el acceso.</p>
<?php if($msg !== ''): ?><div class="notice ok"><?=e($msg)?></div><?php endif; ?>
<?php if($err !== ''): ?><div class="notice err" role="alert"><?=e($err)?></div><?php endif; ?>
<section class="panel"><h2>Agregar usuario</h2><form method="post" action="<?=e($self)?>" autocomplete="off"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="create"><div class="grid">
<input name="nombre" placeholder="Nombre completo" maxlength="160" required><input name="usuario" placeholder="Usuario" pattern="[a-zA-Z0-9._-]{3,80}" maxlength="80" required><input name="email" type="email" placeholder="Correo (opcional)" maxlength="190"><input name="clave" type="password" placeholder="Contraseña (mínimo 8 caracteres)" minlength="8" autocomplete="new-password" required><select name="rol"><option value="operador">Operador</option><option value="admin">Administrador</option></select><button type="submit">Agregar usuario</button></div></form></section>
<section class="panel"><h2>Usuarios registrados</h2><div class="tablewrap"><table><thead><tr><th>Cuenta</th><th>Modificar datos</th><th>Acceso y contraseña</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr><td><strong><?=e($u['username'])?></strong><br><?=e($u['full_name'])?><br><small><?=e($u['email'] ?? '')?></small><br><small><?=((int)$u['active']===1)?'Activo':'Inactivo'?></small></td>
<td><form class="edit" method="post" action="<?=e($self)?>"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=(int)$u['id']?>"><input name="nombre" value="<?=e($u['full_name'])?>" maxlength="160" required><input name="usuario" value="<?=e($u['username'])?>" pattern="[a-zA-Z0-9._-]{3,80}" maxlength="80" required><input name="email" type="email" value="<?=e($u['email'] ?? '')?>" maxlength="190"><select name="rol"><option value="operador" <?=$u['role']==='operador'?'selected':''?>>Operador</option><option value="admin" <?=$u['role']==='admin'?'selected':''?>>Administrador</option></select><button type="submit">Guardar cambios</button></form></td>
<td><div class="actions"><form method="post" action="<?=e($self)?>"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=(int)$u['id']?>"><button class="<?=$u['active']?'danger':'secondary'?>" type="submit"><?=$u['active']?'Desactivar':'Activar'?></button></form><form method="post" action="<?=e($self)?>" autocomplete="off"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?=(int)$u['id']?>"><input type="password" name="clave" minlength="8" placeholder="Nueva contraseña" required><button type="submit">Cambiar clave</button></form></div></td></tr><?php endforeach; ?>
<?php if(!$users): ?><tr><td colspan="3">Todavía no hay usuarios.</td></tr><?php endif; ?></tbody></table></div><p class="muted">La contraseña requiere al menos 8 caracteres. Los roles permitidos son Administrador y Operador.</p></section>
</main></body></html>
