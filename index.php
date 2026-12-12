
<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$user = current_user();
$userId = (int)$user['id'];
$userName = $user['full_name'];
$userRole = $user['role'];
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#0756a5">
<title>Centro de Gestión</title>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root {
    --navy:#063d79;
    --navy2:#0756a5;
    --red:#0756a5;
    --red-dark:#063d79;
    --ink:#24364b;
    --muted:#64748b;
    --line:#d7e2ef;
    --bg:#f3f7fc;
    --white:#fff;
    --shadow:0 8px 28px rgba(6,61,121,.08)
}

* {
    box-sizing:border-box
}

body {
    margin:0;
    background:var(--bg);
    color:var(--ink);
    font:14px/1.5 Inter,"Segoe UI",Arial,sans-serif
}

.app {
    min-height:100vh
}

.sidebar {
    position:fixed;
    inset:0 auto 0 0;
    width:248px;
    background:var(--navy);
    color:#fff;
    padding:20px 14px;
    display:flex;
    flex-direction:column;
    z-index:5;
    overflow:auto
}

.brand {
    display:flex;
    align-items:center;
    gap:11px;
    padding:4px 9px 22px;
    border-bottom:1px solid #ffffff20
}

.brand-mark {
    width:42px;
    height:42px;
    border-radius:12px;
    background:linear-gradient(135deg,#1682d4,#0756a5);
    display:grid;
    place-items:center;
    font-weight:800;
    font-size:15px
}

.brand strong {
    font-size:16px;
    letter-spacing:.5px
}

.brand small {
    display:block;
    color:#c3d7ec;
    font-size:9px;
    letter-spacing:1.3px
}

.nav-label {
    color:#c3d7ec;
    font-size:10px;
    font-weight:700;
    letter-spacing:1.4px;
    margin:23px 10px 8px
}

.nav button {
    width:100%;
    border:0;
    background:transparent;
    color:#d0d0d0;
    text-align:left;
    padding:11px 12px;
    border-radius:8px;
    margin:3px 0;
    display:flex;
    gap:11px;
    align-items:center;
    font:600 13px inherit;
    cursor:pointer
}

.nav button:hover,
.nav button.active {
    background:#ffffff20;
    color:#fff
}

.nav button.active {
    box-shadow:inset 3px 0 var(--red)
}

.ico {
    width:20px;
    text-align:center;
    font-size:16px
}

.sidebar-foot {
    margin-top:auto;
    color:#c3d7ec;
    font-size:10px;
    padding:14px 10px;
    border-top:1px solid #ffffff20
}

.main {
    margin-left:248px;
    min-height:100vh
}

.topbar {
    height:66px;
    background:#fff;
    border-bottom:1px solid var(--line);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 26px;
    position:sticky;
    top:0;
    z-index:4
}

.topbar h1 {
    font-size:17px;
    margin:0
}

.topbar-right {
    display:flex;
    align-items:center;
    gap:12px;
    color:var(--muted);
    font-size:12px
}

.avatar {
    width:34px;
    height:34px;
    border-radius:50%;
    background:#eaf3fc;
    color:var(--red);
    display:grid;
    place-items:center;
    font-weight:800
}

.logout,
.tour-button {
    border:1px solid var(--line);
    background:#fff;
    border-radius:7px;
    padding:8px 11px;
    color:#555;
    font-weight:650;
    cursor:pointer;
    text-decoration:none;
    font-size:12px
}

.logout:hover,
.tour-button:hover {
    background:#eaf3fc;
    color:var(--navy2)
}

.tour-button {
    color:var(--navy2);
    border-color:#b8d2ec
}

.workspace {
    height:calc(100vh - 66px);
    padding:0
}

.workspace iframe {
    width:100%;
    height:100%;
    border:0;
    background:#fff;
    display:block
}

.workspace iframe[hidden] {
    display:none
}

.welcome {
    padding:30px;
    max-width:1200px;
    margin:auto
}

.welcome h2 {
    margin:0 0 5px;
    font-size:23px
}

.welcome p {
    color:var(--muted);
    margin:0 0 22px
}

.tiles {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:16px
}

.tile {
    background:#fff;
    border:1px solid var(--line);
    border-radius:12px;
    padding:20px;
    text-align:left;
    cursor:pointer;
    box-shadow:var(--shadow);
    color:var(--ink)
}

.tile:hover {
    border-color:#8bb9e7;
    transform:translateY(-1px)
}

.tile .tile-ico {
    width:42px;
    height:42px;
    display:grid;
    place-items:center;
    background:#eaf3fc;
    color:var(--red);
    border-radius:10px;
    font-size:20px;
    margin-bottom:12px
}

.tile strong {
    display:block;
    font-size:15px
}

.tile small {
    color:var(--muted)
}

.mobile-toggle {
    display:none;
    border:0;
    background:none;
    font-size:22px;
    cursor:pointer
}

@media(max-width:760px) {
    .sidebar {
        transform:translateX(-100%);
        transition:transform .2s;
        width:260px
    }

    .sidebar.open {
        transform:translateX(0);
        box-shadow:8px 0 30px #0003
    }

    .main {
        margin-left:0
    }

    .mobile-toggle {
        display:block
    }

    .topbar {
        padding:0 14px
    }

    .topbar-right .user-name {
        display:none
    }

    .workspace {
        height:calc(100vh - 60px)
    }

    .welcome {
        padding:20px 14px
    }
}
</style>
</head>

<body>

<div class="app">

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-mark">360</div>
        <div>
            <strong>CENTRO DE GESTIÓN</strong>
            <small>PLATAFORMA INTEGRAL</small>
        </div>
    </div>

    <div class="nav-label">MENÚ PRINCIPAL</div>

    <nav class="nav" aria-label="Navegación principal">

        <button class="active" data-module="home">
            <span class="ico">▦</span>Inicio
        </button>

        <button data-module="rogsi">
            <span class="ico">▤</span>Carta de preaprobación
        </button>

        <button data-module="score360">
            <span class="ico">◉</span>SCORE 360
        </button>

        <button data-module="simulador">
            <span class="ico">＄</span>Simulador de crédito
        </button>

        <button data-module="entregas">
            <span class="ico">▣</span>Documento de entrega
        </button>

    </nav>

    <div class="sidebar-foot">
        CENTRO DE GESTIÓN<br>
        Plataforma PHP · MySQL
    </div>

</aside>

<main class="main">

    <header class="topbar">

        <div style="display:flex;align-items:center;gap:12px">
            <button class="mobile-toggle" id="mobileToggle" aria-label="Abrir menú">☰</button>
            <h1 id="pageTitle">Panel de inicio</h1>
        </div>

        <div class="topbar-right">

            <span class="user-name">
                <?= e($userName) ?> · <?= e($userRole) ?>
            </span>

            <button class="tour-button" id="showTour" type="button">
                Ver recorrido
            </button>

            <div class="avatar">
                <?= e(strtoupper(substr($userName, 0, 1))) ?>
            </div>

            <?php if ($userRole === 'admin'): ?>
                <a class="logout" href="/users.php">Administrar usuarios</a>
            <?php endif; ?>

            <a class="logout" href="/logout.php">Cerrar sesión</a>

        </div>

    </header>

    <section class="workspace" id="workspace">

        <div class="welcome" id="homePanel">

            <h2>Bienvenido al Centro de Gestión</h2>

            <p>
                Selecciona una herramienta desde el panel de navegación
                para trabajar sin salir de esta plataforma.
            </p>

            <div class="tiles">

                <button class="tile" data-open="rogsi">
                    <span class="tile-ico">▤</span>
                    <strong>Carta de preaprobación</strong>
                    <small>Cartas de preaprobación y gestión de usuarios</small>
                </button>

                <button class="tile" data-open="score360">
                    <span class="tile-ico">◉</span>
                    <strong>SCORE 360</strong>
                    <small>Evaluación e informes de inteligencia crediticia</small>
                </button>

                <button class="tile" data-open="simulador">
                    <span class="tile-ico">＄</span>
                    <strong>Simulador de Crédito</strong>
                    <small>Cuotas, intereses y tabla de amortización</small>
                </button>

                <button class="tile" data-open="entregas">
                    <span class="tile-ico">▣</span>
                    <strong>Documento de entrega</strong>
                    <small>Generación de documentos PDF</small>
                </button>

            </div>
        </div>

        <iframe
            id="moduleFrame"
            title="Módulo de trabajo"
            loading="lazy"
            hidden>
        </iframe>

    </section>

</main>
</div>

<script>
const modules = {
    home: {
        title: 'Panel de inicio',
        url: null
    },
    rogsi: {
        title: 'Carta de preaprobación',
        url: 'rogsi.php'
    },
    score360: {
        title: 'SCORE 360 · Inteligencia crediticia',
        url: 'modules/score360/index.php'
    },
    simulador: {
        title: 'Simulador de Crédito',
        url: 'modules/simulador/index.php'
    },
    entregas: {
        title: 'Documento de entrega',
        url: 'modules/entregas/index.php'
    }
};

const frame = document.getElementById('moduleFrame');
const home = document.getElementById('homePanel');
const title = document.getElementById('pageTitle');
const sidebar = document.getElementById('sidebar');

function openModule(key) {
    const item = modules[key];

    if (!item) return;

    title.textContent = item.title;

    document.querySelectorAll('.nav button').forEach(button => {
        button.classList.toggle(
            'active',
            button.dataset.module === key
        );
    });

    if (item.url) {
        home.hidden = true;
        frame.hidden = false;

        if (frame.src !== new URL(item.url, location.href).href) {
            frame.src = item.url;
        }
    } else {
        frame.hidden = true;
        home.hidden = false;
    }

    sidebar.classList.remove('open');
}

document.querySelectorAll('[data-module]').forEach(button => {
    button.addEventListener('click', () => {
        openModule(button.dataset.module);
    });
});

document.querySelectorAll('[data-open]').forEach(button => {
    button.addEventListener('click', () => {
        openModule(button.dataset.open);
    });
});

document.getElementById('mobileToggle').addEventListener('click', () => {
    sidebar.classList.toggle('open');
});

/* Recorrido de bienvenida con SweetAlert2 */

const tourKey = 'centro_gestion_tour_usuario_<?= $userId ?>';

const tourSteps = [
    {
        title: '¡Bienvenido al Centro de Gestión!',
        text: 'Esta plataforma reúne tus herramientas de trabajo en un solo lugar. Te mostraremos cómo utilizar el menú principal.'
    },
    {
        title: 'Carta de preaprobación',
        text: 'Desde aquí puedes acceder al módulo de cartas de preaprobación y sus funcionalidades.'
    },
    {
        title: 'SCORE 360',
        text: 'Este módulo permite acceder a las herramientas de evaluación e inteligencia crediticia.'
    },
    {
        title: 'Simulador de crédito',
        text: 'Aquí puedes trabajar con cuotas, intereses y tablas de amortización.'
    },
    {
        title: 'Documento de entrega',
        text: 'Desde este apartado puedes acceder a la generación de documentos PDF.'
    },
    {
        title: '¡Todo listo!',
        text: 'Ya conoces las principales herramientas. Puedes repetir este recorrido cuando quieras desde el botón Ver recorrido.'
    }
];

async function startTour() {

    for (let i = 0; i < tourSteps.length; i++) {

        const step = tourSteps[i];

        const result = await Swal.fire({
            icon: i === 0 ? 'success' : 'info',
            title: step.title,
            text: step.text,
            confirmButtonText: i === tourSteps.length - 1
                ? 'Finalizar'
                : 'Siguiente',
            showCancelButton: true,
            cancelButtonText: 'Omitir recorrido',
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonColor: '#0756a5',
            cancelButtonColor: '#64748b',
            width: '520px'
        });

        if (result.isDismissed || result.isConfirmed === false) {
            break;
        }
    }

    try {
        localStorage.setItem(tourKey, 'completed');
    } catch (error) {
        console.warn('No se pudo guardar el estado del recorrido.');
    }
}

document.getElementById('showTour').addEventListener('click', () => {
    startTour();
});

/* Mostrar automáticamente solo la primera vez por usuario */

try {
    if (!localStorage.getItem(tourKey)) {
        startTour();
    }
} catch (error) {
    console.warn('El navegador no permite guardar el recorrido.');
}
</script>

</body>
</html>
