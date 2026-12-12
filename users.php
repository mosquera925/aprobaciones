<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$msg = '';
$err = '';

function user_by_id(int $id): ?array {
    $q = db()->prepare('SELECT id, username, email, full_name, role, active FROM users WHERE id=?');
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ?: null;
}
function active_admins(): int {
    return (int) db()->query("SELECT COUNT(*) FROM users WHERE role='admin' AND active=1")->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            $name = trim($_POST['nombre'] ?? '');
            $username = trim($_POST['usuario'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = (string)($_POST['clave'] ?? '');
            $role = $_POST['rol'] ?? 'operador';

            if ($name === '' || !preg_match('/^[a-zA-Z0-9._-]{3,80}$/', $username)
                || strlen($password) < 14 || !in_array($role, ['admin', 'operador'], true)
                || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
                throw new RuntimeException('Revise los datos. El usuario debe tener entre 3 y 80 caracteres y la contraseña al menos 14 caracteres.');
            }
            $stmt = db()->prepare('INSERT INTO users(username,email,full_name,password_hash,role) VALUES(?,?,?,?,?)');
            $stmt->execute([$username, $email !== '' ? $email : null, $name, password_hash($password, PASSWORD_DEFAULT), $role]);
            $msg = 'Usuario creado correctamente.';
        } elseif ($action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $old = user_by_id($id);
            if (!$old) throw new RuntimeException('El usuario seleccionado ya no existe.');

            $name = trim($_POST['nombre'] ?? '');
            $username = trim($_POST['usuario'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['rol'] ?? '';
            if ($name === '' || !preg_match('/^[a-zA-Z0-9._-]{3,80}$/', $username)
                || !in_array($role, ['admin', 'operador'], true)
                || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
                throw new RuntimeException('Revise el nombre, usuario, correo y rol ingresados.');
            }
            if ($id === (int)current_user()['id'] && $role !== 'admin') {
                throw new RuntimeException('No puede quitarse su propio rol de administrador.');
            }
            if ($old['role'] === 'admin' && $old['active'] && $role !== 'admin' && active_admins() <= 1) {
                throw new RuntimeException('No puede quitar el rol al último administrador activo.');
            }
            $stmt = db()->prepare('UPDATE users SET username=?, email=?, full_name=?, role=? WHERE id=?');
            $stmt->execute([$username, $email !== '' ? $email : null, $name, $role, $id]);
            if ($id === (int)current_user()['id']) {
                $_SESSION['user']['username'] = $username;
                $_SESSION['user']['full_name'] = $name;
                $_SESSION['user']['role'] = $role;
            }
            $msg = 'Los datos del usuario fueron modificados correctamente.';
        } elseif ($action === 'toggle') {
            $id = (int)($_POST['id'] ?? 0);
            $target = user_by_id($id);
            if (!$target) throw new RuntimeException('El usuario seleccionado no existe.');
            if ($id === (int)current_user()['id']) throw new RuntimeException('No puede desactivar su propia cuenta.');
            if ($target['active'] && $target['role'] === 'admin' && active_admins() <= 1) {
                throw new RuntimeException('No puede desactivar al último administrador activo.');
            }
            db()->prepare('UPDATE users SET active=1-active WHERE id=?')->execute([$id]);
            $msg = $target['active'] ? 'Usuario desactivado.' : 'Usuario activado.';
        } elseif ($action === 'reset') {
            $id = (int)($_POST['id'] ?? 0);
            $password = (string)($_POST['clave'] ?? '');
            if (!user_by_id($id)) throw new RuntimeException('El usuario seleccionado no existe.');
            if (strlen($password) < 14) throw new RuntimeException('La contraseña debe tener al menos 14 caracteres.');
            db()->prepare('UPDATE users SET password_hash=?, must_change_password=1 WHERE id=?')
                ->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
            $msg = 'Contraseña restablecida. El usuario deberá cambiarla al iniciar sesión.';
        } else {
            throw new RuntimeException('Acción no reconocida.');
        }
    } catch (PDOException $x) {
        $err = 'No se pudo guardar. Compruebe que el nombre de usuario y el correo no estén registrados por otra cuenta.';
    } catch (Throwable $x) {
        $err = $x->getMessage();
    }
}

$users = db()->query('SELECT id, username, email, full_name, role, active, created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Administración de usuarios</title>
<style>
*{box-sizing:border-box}body{font:14px Arial,sans-serif;background:#f3f7fc;color:#24364b;margin:0;padding:24px}
.wrap{max-width:1200px;margin:auto}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
a{color:#0756a5}.panel{background:#fff;padding:22px;border:1px solid #d7e2ef;border-radius:12px;margin:18px 0;box-shadow:0 4px 14px #183b5b0d}
h1{margin:12px 0}h2{margin-top:0}.muted{color:#64748b}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:10px}
input,select,button{font:inherit;padding:10px;border:1px solid #cbd8e7;border-radius:6px;min-width:0}
input:focus,select:focus{outline:2px solid #9bc8f1;border-color:#0756a5}
button{background:#0756a5;color:#fff;border:0;cursor:pointer;font-weight:600}button:hover{background:#064680}
button.secondary{background:#526579}button.danger{background:#a83232}.ok,.err{padding:11px 14px;border-radius:7px}.ok{color:#176b38;background:#eaf7ef}.err{color:#a22;background:#fff0f0}
.tablewrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:850px}td,th{text-align:left;padding:12px 9px;border-bottom:1px solid #e3eaf2;vertical-align:top}th{background:#f7f9fc}
.actions{display:flex;gap:7px;flex-wrap:wrap}.actions form{margin:0}.actions button{padding:8px 10px}.editform{display:grid;grid-template-columns:repeat(4,minmax(130px,1fr));gap:8px;align-items:center}.editform button{grid-column:auto}
small{color:#64748b}@media(max-width:760px){body{padding:13px}.panel{padding:15px}.editform{grid-template-columns:1fr 1fr}}
</style>
</head>
<body><main class="wrap">
<div class="top"><div><a href="index.php">← Volver al panel</a><h1>Administración de usuarios</h1><p class="muted">Crea cuentas, modifica datos, cambia roles, activa o desactiva usuarios y restablece contraseñas.</p></div></div>
<?php if($msg): ?><p class="ok"><?=e($msg)?></p><?php endif; ?>
<?php if($err): ?><p class="err"><?=e($err)?></p><?php endif; ?>

<section class="panel">
<h2>Agregar usuario</h2>
<form method="post" autocomplete="off">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="create">
<div class="grid">
<input name="nombre" placeholder="Nombre completo" maxlength="160" required>
<input name="usuario" placeholder="Usuario (sin espacios)" pattern="[a-zA-Z0-9._-]{3,80}" maxlength="80" required>
<input name="email" type="email" placeholder="Correo (opcional)" maxlength="190">
<input name="clave" type="password" minlength="14" placeholder="Contraseña (mín. 14)" autocomplete="new-password" required>
<select name="rol"><option value="operador">Operador</option><option value="admin">Administrador</option></select>
<button type="submit">Agregar usuario</button>
</div>
</form>
</section>

<section class="panel">
<h2>Usuarios registrados</h2>
<div class="tablewrap"><table>
<thead><tr><th>Cuenta</th><th>Modificar datos</th><th>Estado y seguridad</th></tr></thead><tbody>
<?php foreach($users as $u): ?>
<tr>
<td><strong><?=e($u['username'])?></strong><br><?=e($u['full_name'])?><br><small><?=e($u['email'] ?? '')?></small><br><small><?= $u['active'] ? 'Activo' : 'Inactivo' ?></small></td>
<td>
<form method="post" class="editform" autocomplete="off">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=(int)$u['id']?>">
<input name="nombre" value="<?=e($u['full_name'])?>" placeholder="Nombre completo" maxlength="160" required>
<input name="usuario" value="<?=e($u['username'])?>" placeholder="Usuario" pattern="[a-zA-Z0-9._-]{3,80}" maxlength="80" required>
<input name="email" type="email" value="<?=e($u['email'] ?? '')?>" placeholder="Correo opcional" maxlength="190">
<select name="rol"><option value="operador" <?=$u['role']==='operador'?'selected':''?>>Operador</option><option value="admin" <?=$u['role']==='admin'?'selected':''?>>Administrador</option></select>
<button type="submit">Guardar cambios</button>
</form>
</td>
<td><div class="actions">
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=(int)$u['id']?>"><button class="<?=$u['active']?'danger':'secondary'?>" type="submit"><?=$u['active']?'Desactivar':'Activar'?></button></form>
<form method="post" class="actions" autocomplete="off"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?=(int)$u['id']?>"><input type="password" name="clave" minlength="14" placeholder="Nueva contraseña" autocomplete="new-password" required><button type="submit">Restablecer clave</button></form>
</div></td>
</tr>
<?php endforeach; ?>
<?php if(!$users): ?><tr><td colspan="3">No hay usuarios registrados.</td></tr><?php endif; ?>
</tbody></table></div>
<p class="muted">La contraseña debe tener al menos 14 caracteres. Los roles válidos son Administrador y Operador. Por seguridad, no se permite desactivar ni quitar el rol al último administrador activo.</p>
</section>
</main></body></html>
