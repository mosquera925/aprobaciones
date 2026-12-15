
<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generador de Citas</title>

<!-- Librería para generar PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
:root {
    --primary: #b43d35;
    --primary-dark: #922f29;
    --green: #698b76;
    --gold: #d5a83d;
    --background: #f5f6fa;
    --white: #fff;
    --text: #30343b;
    --muted: #777;
    --border: #e5e7eb;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: var(--background);
    color: var(--text);
}

.container {
    max-width: 850px;
    margin: auto;
}

.header {
    margin-bottom: 25px;
}

.header h1 {
    margin: 0;
    font-size: 25px;
}

.header p {
    color: var(--muted);
    font-size: 14px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.card h2 {
    margin-top: 0;
    font-size: 19px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

label {
    font-size: 13px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border);
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}

input:focus {
    border-color: var(--primary);
}

.actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 22px;
}

button {
    border: none;
    border-radius: 7px;
    padding: 13px 20px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-dark);
}

.btn-primary:disabled {
    opacity: .6;
    cursor: wait;
}

/* COMPROBANTE */

#comprobante {
    position: fixed;
    left: -10000px;
    top: 0;
    width: 700px;
    background: white;
    color: #303030;
    font-family: Arial, sans-serif;
    overflow: hidden;
}

.barra {
    height: 24px;
    display: flex;
    background: var(--primary);
}

.barra span:nth-child(1) {
    width: 46%;
    background: #b43d35;
}

.barra span:nth-child(2) {
    width: 24%;
    background: #698b76;
}

.barra span:nth-child(3) {
    width: 12%;
    background: #d5a83d;
}

.barra span:nth-child(4) {
    flex: 1;
    background: #b43d35;
}

.ticket-header {
    text-align: center;
    padding: 30px 20px 20px;
}

.avatar {
    width: 75px;
    height: 75px;
    border: 2px solid #e9eeee;
    border-radius: 50%;
    margin: 0 auto 15px;
    background: #f2f7fa;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 43px;
}

.ticket-header h1 {
    color: #ae3933;
    font-size: 29px;
    font-weight: 900;
    margin: 10px 0 8px;
}

.ticket-header h3 {
    color: #92342e;
    font-size: 13px;
    letter-spacing: 1.5px;
    margin: 0 0 20px;
}

.codigo {
    display: inline-block;
    background: #b43d35;
    color: white;
    padding: 11px 24px;
    border-radius: 4px;
    font-weight: bold;
    font-size: 17px;
    letter-spacing: 1px;
}

.ticket-body {
    padding: 0 38px 25px;
}

.dato {
    border: 1px solid #e1e1e1;
    border-left: 5px solid #698b76;
    border-radius: 4px;
    padding: 15px 17px;
    margin-bottom: 11px;
    min-height: 69px;
    background: #fcfcfc;
}

.dato small {
    display: block;
    font-size: 12px;
    color: #a33b34;
    font-weight: bold;
    margin-bottom: 8px;
    letter-spacing: .4px;
}

.dato strong {
    display: block;
    font-size: 16px;
    color: #252525;
}

.aviso {
    margin-top: 16px;
    padding: 15px;
    background: #fffaf0;
    border-left: 5px solid #d5a83d;
    font-size: 12px;
    line-height: 1.5;
    font-weight: bold;
    color: #55503e;
}

.asesor {
    background: #f1f7f3;
    border: 1px solid #e0e8e1;
    border-radius: 3px;
    margin-top: 14px;
    padding: 27px 15px 20px;
    text-align: center;
    min-height: 240px;
}

.asesor-icon {
    font-size: 82px;
    margin-bottom: 10px;
}

.asesor p {
    font-size: 13px;
    margin: 5px 0 25px;
    color: #444;
}

.asesor h2 {
    color: #164d85;
    font-size: 19px;
    margin: 0;
    font-weight: 900;
}

.ubicacion {
    margin-top: 18px;
    padding: 20px 15px;
    background: #fafaf9;
    border: 1px solid #eeeeee;
    text-align: center;
}

.ubicacion h3 {
    color: #a43b34;
    font-size: 14px;
    margin: 0 0 12px;
}

.ubicacion p {
    font-size: 13px;
    font-weight: bold;
    color: #555;
    margin: 0 0 20px;
}

.ubicacion strong {
    font-size: 13px;
    color: #555;
}

.estado {
    text-align: center;
    padding: 17px;
}

.estado span {
    display: inline-block;
    padding: 11px 22px;
    background: #edf5ef;
    border: 1px solid #dce9df;
    border-radius: 4px;
    color: #60816a;
    font-weight: bold;
    font-size: 13px;
}

.ticket-footer {
    text-align: center;
}

.ticket-footer .mensaje {
    background: #b43d35;
    color: white;
    padding: 15px;
    font-size: 12px;
    font-weight: bold;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.ticket-footer .gracias {
    padding: 17px;
    color: #999;
    font-size: 12px;
}

@media(max-width: 600px) {
    body {
        padding: 14px;
    }

    .card {
        padding: 18px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .actions button {
        width: 100%;
    }
}
</style>
</head>

<body>

<div class="container">

    <header class="header">
        <h1>Gestión de Citas</h1>
        <p>Generación y descarga de comprobantes de citas.</p>
    </header>

    <section class="card">

        <h2>Generar comprobante de cita</h2>

        <form id="formCita">

            <div class="form-grid">

                <div class="field">
                    <label for="cliente">Nombre del cliente</label>
                    <input
                        type="text"
                        id="cliente"
                        placeholder="Ingrese el nombre del cliente"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="field">
                    <label for="asesor">Asesor responsable</label>
                    <input
                        type="text"
                        id="asesor"
                        placeholder="Nombre del asesor"
                        maxlength="100"
                        required
                    >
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
                    ↓ Descargar comprobante PDF
                </button>
            </div>

        </form>

    </section>

</div>

<!-- DOCUMENTO QUE SE CONVIERTE EN PDF -->

<div id="comprobante">

    <div class="barra">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="ticket-header">

        <div class="avatar">👨🏻‍💼</div>

        <h1>CONFIRMACIÓN DE CITA</h1>

        <h3>SISTEMA NACIONAL DE AGENDAMIENTO</h3>

        <div class="codigo" id="pdfCodigo">
            CÓDIGO: CT-0000
        </div>

    </div>

    <div class="ticket-body">

        <div class="dato">
            <small>👤 CLIENTE</small>
            <strong id="pdfCliente"></strong>
        </div>

        <div class="dato">
            <small>🗓 FECHA DE ATENCIÓN</small>
            <strong id="pdfFecha"></strong>
        </div>

        <div class="dato">
            <small>◷ HORA PROGRAMADA</small>
            <strong id="pdfHora"></strong>
        </div>

        <div class="aviso">
            ⚠️ PROCURE SER PUNTUAL Y PRESENTAR TODOS LOS REQUISITOS
            SOLICITADOS PARA EVITAR RETRASOS EN SU ATENCIÓN.
        </div>

        <div class="asesor">

            <div class="asesor-icon">👨🏻‍💻</div>

            <p>COORDINADOR(A) EN PLANIFICACIÓN Y GESTIÓN FINANCIERA</p>

            <h2 id="pdfAsesor"></h2>

        </div>

    </div>

    <div class="ubicacion">

        <h3>📍 UBICACIÓN</h3>

        <p>
            Avenida Huayna Cápac &amp; Av. González Suárez - Cuenca - Ecuador
        </p>

        <strong>Cuenca Centro</strong>

    </div>

    <div class="estado">
        <span>✔ CITA AGENDADA</span>
    </div>

    <div class="ticket-footer">

        <div class="barra">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="mensaje">
            PRESENTE ESTE COMPROBANTE EL DÍA DE SU CITA
        </div>

        <div class="gracias">
            Gracias por confiar en nosotros
        </div>

    </div>

</div>

<script>
const formulario = document.getElementById('formCita');
const boton = document.getElementById('btnDescargar');

function generarCodigo() {
    const numero = Math.floor(1000 + Math.random() * 9000);
    return 'CT-' + numero;
}

function fechaEnEspanol(fecha) {
    const partes = fecha.split('-');

    const fechaLocal = new Date(
        Number(partes[0]),
        Number(partes[1]) - 1,
        Number(partes[2])
    );

    return fechaLocal.toLocaleDateString('es-EC', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).toUpperCase();
}

function horaEnFormato12(hora) {
    const [horas, minutos] = hora.split(':').map(Number);

    const periodo = horas >= 12 ? 'PM' : 'AM';
    const hora12 = horas % 12 || 12;

    return hora12 + ':' +
        String(minutos).padStart(2, '0') +
        ':00 ' + periodo;
}

function nombreArchivo(nombre, codigo) {

    const nombreLimpio = nombre
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-zA-Z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '');

    return 'Cita_' + nombreLimpio + '_' + codigo + '.pdf';
}

formulario.addEventListener('submit', async function(e) {

    e.preventDefault();

    if (!formulario.reportValidity()) return;

    if (typeof html2pdf === 'undefined') {
        alert('No se pudo cargar el generador PDF. Compruebe su conexión a Internet.');
        return;
    }

    const cliente = document.getElementById('cliente').value.trim();
    const asesor = document.getElementById('asesor').value.trim();
    const fecha = document.getElementById('fecha').value;
    const hora = document.getElementById('hora').value;

    if (!cliente || !asesor || !fecha || !hora) {
        alert('Complete todos los campos.');
        return;
    }

    if (!/^\d{4}-\d{2}-\d{2}$/.test(fecha) ||
        !/^\d{2}:\d{2}$/.test(hora)) {
        alert('La fecha o la hora no son válidas.');
        return;
    }

    const codigo = generarCodigo();

    // Colocar datos directamente en el comprobante.
    document.getElementById('pdfCodigo').textContent =
        'CÓDIGO: ' + codigo;

    document.getElementById('pdfCliente').textContent =
        cliente.toUpperCase();

    document.getElementById('pdfAsesor').textContent =
        asesor.toUpperCase();

    document.getElementById('pdfFecha').textContent =
        fechaEnEspanol(fecha);

    document.getElementById('pdfHora').textContent =
        horaEnFormato12(hora);

    boton.disabled = true;
    boton.textContent = 'Generando PDF...';

    try {

        const elemento = document.getElementById('comprobante');

        const opciones = {
            margin: 0,
            filename: nombreArchivo(cliente, codigo),

            image: {
                type: 'jpeg',
                quality: 0.98
            },

            html2canvas: {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false
            },

            jsPDF: {
                unit: 'px',
                format: [700, 1160],
                orientation: 'portrait'
            },

            pagebreak: {
                mode: ['avoid-all']
            }
        };

        await html2pdf()
            .set(opciones)
            .from(elemento)
            .save();

    } catch (error) {

        console.error(error);
        alert('No se pudo generar el comprobante PDF.');

    } finally {

        boton.disabled = false;
        boton.textContent = '↓ Descargar comprobante PDF';

    }

});
</script>

</body>
</html>
