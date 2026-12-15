<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generar comprobante de cita</title>
<style>
:root {
    --primary: #8f342b;
    --background: #f5f6fa;
    --white: #fff;
    --text: #30343b;
    --muted: #777;
    --border: #e5e7eb;
}
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: var(--background);
    color: var(--text);
}
.container { max-width: 850px; margin: auto; }
.header { margin-bottom: 25px; }
.header h1 { margin: 0; font-size: 25px; }
.header p { color: var(--muted); margin-bottom: 0; }
.card {
    background: var(--white);
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}
.card h2 { margin-top: 0; font-size: 19px; }
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}
.field { display: flex; flex-direction: column; gap: 7px; }
label { font-size: 13px; font-weight: bold; }
input {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border);
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}
input:focus { border-color: var(--primary); }
.actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 22px;
}
button {
    border: 0;
    border-radius: 7px;
    padding: 13px 19px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
}
.btn-primary { background: var(--primary); color: white; }
.btn-primary:hover { background: #6f2825; }
.btn-primary:disabled { opacity: .65; cursor: wait; }
.message { margin-top: 14px; font-size: 13px; color: var(--muted); }
@media(max-width: 600px) {
    body { padding: 14px; }
    .card { padding: 18px; }
    .form-grid { grid-template-columns: 1fr; }
    .actions button { width: 100%; }
}
</style>
</head>
<body>
<div class="container">
    <header class="header">
        <h1>Gestión de Citas</h1>
        <p>Complete los datos y descargue el comprobante en formato PNG.</p>
    </header>

    <section class="card">
        <h2>Generar comprobante</h2>
        <form id="formCita">
            <div class="form-grid">
                <div class="field">
                    <label for="cliente">Nombre del cliente</label>
                    <input type="text" id="cliente" maxlength="70"
                           placeholder="Ingrese el nombre del cliente" required>
                </div>
                <div class="field">
                    <label for="asesor">Asesor responsable</label>
                    <input type="text" id="asesor" maxlength="70"
                           placeholder="Ingrese el nombre del asesor" required>
                </div>
                <div class="field">
                    <label for="fecha">Fecha de atención</label>
                    <input type="date" id="fecha" required>
                </div>
                <div class="field">
                    <label for="hora">Hora programada</label>
                    <input type="time" id="hora" required>
                </div>
            </div>
            <div class="actions">
                <button type="submit" class="btn-primary" id="btnDescargar">
                    Descargar comprobante PNG
                </button>
            </div>
            <div class="message" id="mensaje" role="status"></div>
        </form>
    </section>
</div>

<!-- Esta es la imagen original usada como plantilla del comprobante. -->
<img id="plantillaCita" src="plantilla_cita.webp" alt=""
     style="display:none">

<script>
const formulario = document.getElementById('formCita');
const boton = document.getElementById('btnDescargar');
const mensaje = document.getElementById('mensaje');
const plantilla = document.getElementById('plantillaCita');

function generarCodigo() {
    return 'CT-' + Math.floor(1000 + Math.random() * 9000);
}

function fechaEnEspanol(valor) {
    const [anio, mes, dia] = valor.split('-').map(Number);
    const fecha = new Date(anio, mes - 1, dia, 12, 0, 0);
    return new Intl.DateTimeFormat('es-EC', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(fecha).toUpperCase();
}

function horaEnFormato12(valor) {
    const [horas, minutos] = valor.split(':').map(Number);
    const periodo = horas >= 12 ? 'PM' : 'AM';
    const hora12 = horas % 12 || 12;
    return hora12 + ':' + String(minutos).padStart(2, '0') +
           ':00 ' + periodo;
}

function ajustarTexto(ctx, texto, x, y, anchoMaximo, tamano, peso, color, alineacion) {
    let size = tamano;
    ctx.textAlign = alineacion || 'left';
    ctx.textBaseline = 'alphabetic';
    ctx.fillStyle = color;
    do {
        ctx.font = peso + ' ' + size + 'px Arial, sans-serif';
        if (ctx.measureText(texto).width <= anchoMaximo || size <= 10) break;
        size--;
    } while (size > 10);
    ctx.fillText(texto, x, y);
}

function nombreSeguro(texto) {
    return texto.normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-zA-Z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '') || 'Cliente';
}

function dibujarComprobante(datos) {
    return new Promise((resolve, reject) => {
        if (!plantilla.complete || !plantilla.naturalWidth) {
            reject(new Error('No se pudo cargar plantilla_cita.webp'));
            return;
        }

        const canvas = document.createElement('canvas');
        canvas.width = plantilla.naturalWidth;
        canvas.height = plantilla.naturalHeight;

        const ctx = canvas.getContext('2d');
        ctx.drawImage(plantilla, 0, 0);

        // Se reemplazan los datos de ejemplo sin modificar el diseño original.
        const sx = canvas.width / 700;
        const sy = canvas.height / 1160;
        ctx.save();
        ctx.scale(sx, sy);

        // Código, conservando el fondo rojo del diseño.
        ctx.fillStyle = '#b43d35';
        ctx.fillRect(254, 220, 192, 37);
        ajustarTexto(ctx, 'CÓDIGO: ' + datos.codigo,
            350, 245, 178, 16, 'bold', '#ffffff', 'center');

        // Cliente.
        ctx.fillStyle = '#fcfcfc';
        ctx.fillRect(58, 309, 602, 34);
        ajustarTexto(ctx, datos.cliente.toUpperCase(),
            61, 330, 575, 16, 'bold', '#252525', 'left');

        // Fecha.
        ctx.fillStyle = '#fcfcfc';
        ctx.fillRect(58, 390, 602, 34);
        ajustarTexto(ctx, datos.fecha,
            61, 412, 575, 15, 'bold', '#252525', 'left');

        // Hora.
        ctx.fillStyle = '#fcfcfc';
        ctx.fillRect(58, 472, 602, 34);
        ajustarTexto(ctx, datos.hora,
            61, 494, 575, 16, 'bold', '#252525', 'left');

        // Nombre del asesor.
        ctx.fillStyle = '#f1f7f3';
        ctx.fillRect(185, 808, 330, 39);
        ajustarTexto(ctx, datos.asesor.toUpperCase(),
            350, 831, 300, 19, 'bold', '#164d85', 'center');

        ctx.restore();

        canvas.toBlob(blob => {
            if (blob) resolve(blob);
            else reject(new Error('No se pudo crear la imagen PNG.'));
        }, 'image/png');
    });
}

formulario.addEventListener('submit', async function(event) {
    event.preventDefault();
    mensaje.textContent = '';

    if (!formulario.reportValidity()) return;

    const cliente = document.getElementById('cliente').value.trim();
    const asesor = document.getElementById('asesor').value.trim();
    const fecha = document.getElementById('fecha').value;
    const hora = document.getElementById('hora').value;

    if (!cliente || !asesor || !fecha || !hora) return;

    if (!plantilla.complete || !plantilla.naturalWidth) {
        mensaje.textContent =
            'No se encontró plantilla_cita.webp. Debe estar junto al archivo PHP.';
        return;
    }

    boton.disabled = true;
    boton.textContent = 'Generando imagen...';

    try {
        const codigo = generarCodigo();
        const blob = await dibujarComprobante({
            codigo,
            cliente,
            asesor,
            fecha: fechaEnEspanol(fecha),
            hora: horaEnFormato12(hora)
        });

        const url = URL.createObjectURL(blob);
        const enlace = document.createElement('a');
        enlace.href = url;
        enlace.download = 'Cita_' + nombreSeguro(cliente) + '_' + codigo + '.png';
        document.body.appendChild(enlace);
        enlace.click();
        enlace.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1500);
        mensaje.textContent = 'Comprobante PNG descargado correctamente.';
    } catch (error) {
        console.error(error);
        mensaje.textContent = error.message || 'No se pudo generar el comprobante.';
    } finally {
        boton.disabled = false;
        boton.textContent = 'Descargar comprobante PNG';
    }
});
</script>
</body>
</html>
