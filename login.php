
<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    header('Location: /index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $who = trim($_POST['usuario'] ?? '');
    $pass = (string)($_POST['clave'] ?? '');

    try {
        $st = db()->prepare(
            'SELECT * FROM users WHERE (username=:u OR email=:e) AND active=1 LIMIT 1'
        );

        $st->execute(['u' => $who, 'e' => $who]);
        $u = $st->fetch();

        if ($u && password_verify($pass, $u['password_hash'])) {
            login_user($u);

            if ((int)$u['must_change_password'] === 1) {
                header('Location: /change-password.php');
                exit;
            }

            header('Location: /index.php');
            exit;
        }
    } catch (Throwable $ex) {
        $error = 'No se pudo conectar con la base de datos. Revise la configuración del servidor.';
    }

    if (!$error) {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0756a5">
<title>Ingreso | Centro de Gestión</title>

<style>
:root {
    --blue: #0756a5;
    --blue2: #063d79;
    --ink: #24364b;
    --muted: #64748b;
    --line: #d7e2ef;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #eef5fc, #f8fbff, #e4effa);
    font: 14px/1.5 "Segoe UI", Arial, sans-serif;
    color: var(--ink);
    display: flex;
    flex-direction: column;
}

.topline {
    height: 7px;
    background: var(--blue);
    width: 100%;
}

header {
    height: 76px;
    background: #fff;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
}

.brandmark {
    width: 43px;
    height: 43px;
    border-radius: 8px;
    background: var(--blue);
    color: #fff;
    display: grid;
    place-items: center;
    font-size: 16px;
    font-weight: 800;
    box-shadow: 0 4px 10px #0756a522;
}

.brand strong {
    display: block;
    color: var(--blue2);
    font-size: 16px;
    letter-spacing: .2px;
}

.brand small {
    display: block;
    color: #667b92;
    font-size: 10px;
    letter-spacing: 1.2px;
    font-weight: 700;
}

main {
    flex: 1;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 35px 18px;
}

.card {
    width: 100%;
    max-width: 420px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 14px 36px #153d6612;
}

.card h2 {
    margin: 0;
    color: var(--blue2);
    font-size: 25px;
    text-align: center;
}

.subtitle {
    margin: 7px 0 25px;
    color: var(--muted);
    text-align: center;
}

label {
    display: block;
    margin: 16px 0 6px;
    font-weight: 650;
    color: #314c6a;
}

input {
    width: 100%;
    height: 46px;
    border: 1px solid #cbd8e7;
    border-radius: 6px;
    padding: 0 13px;
    font: inherit;
    color: var(--ink);
    background: #fff;
}

input:focus {
    outline: 3px solid #0b65b51c;
    border-color: var(--blue);
}

.password-wrap {
    position: relative;
}

.password-wrap input {
    padding-right: 75px;
}

.showpass {
    position: absolute;
    right: 8px;
    top: 7px;
    height: 32px;
    border: 0;
    background: transparent;
    color: var(--blue);
    font-weight: 700;
    cursor: pointer;
}

.submit {
    margin-top: 24px;
    width: 100%;
    height: 46px;
    border: 0;
    border-radius: 6px;
    background: var(--blue);
    color: #fff;
    font-weight: 750;
    font-size: 15px;
    cursor: pointer;
}

.submit:hover {
    background: var(--blue2);
}

.demo {
    margin: 15px 0;
    padding: 11px 13px;
    border-radius: 6px;
    background: #fff0f0;
    color: #a12c2c;
    font-size: 13px;
    border: 1px solid #f2cccc;
}

.note {
    margin: 18px 0 0;
    color: #6b7d91;
    font-size: 12px;
    text-align: center;
}

footer {
    text-align: center;
    color: #708198;
    font-size: 11px;
    padding: 17px;
    background: #fff;
    border-top: 1px solid var(--line);
}

@media(max-width: 480px) {
    header {
        height: 68px;
    }

    .card {
        padding: 25px 21px;
    }
}
</style>
</head>

<body>

<div class="topline"></div>

<header>
    <div class="brandmark">CG</div>
    <div class="brand">
        <strong>CENTRO DE GESTIÓN</strong>
        <small>PLATAFORMA INTEGRAL</small>
    </div>
</header>

<main>
    <section class="card">
        <h2>Iniciar sesión</h2>
        <p class="subtitle">Ingresa tus credenciales para continuar</p>

        <?php if ($error): ?>
            <div class="demo" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="post" action="/login.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <label for="usuario">Usuario o correo electrónico</label>
            <input
                id="usuario"
                name="usuario"
                autocomplete="username"
                placeholder="Ingresa tu usuario"
                required
                autofocus
            >

            <label for="clave">Contraseña</label>

            <div class="password-wrap">
                <input
                    id="clave"
                    name="clave"
                    type="password"
                    autocomplete="current-password"
                    placeholder="Ingresa tu contraseña"
                    required
                >
                <button class="showpass" type="button" id="togglePass">
                    Mostrar
                </button>
            </div>

            <button class="submit" type="submit">
                Ingresar a la plataforma
            </button>
        </form>

        <p class="note">
            Si no tienes acceso, solicita una cuenta al administrador.
        </p>
    </section>
</main>

<footer>
    Centro de Gestión · Plataforma integral
</footer>

<script>
document.getElementById('togglePass').addEventListener('click', function () {
    const p = document.getElementById('clave');
    p.type = p.type === 'password' ? 'text' : 'password';
    this.textContent = p.type === 'password' ? 'Mostrar' : 'Ocultar';
});
</script>

</body>
</html>
