
<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo de Citas</title>

<style>
:root {
    --primary: #8f342b;
    --primary-dark: #6f2825;
    --background: #f5f6fa;
    --white: #fff;
    --text: #30343b;
    --muted: #777;
    --border: #e5e7eb;
    --danger: #c0392b;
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
    max-width: 1100px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.header h1 {
    margin: 0;
    font-size: 27px;
}

.header p {
    color: var(--muted);
    margin-bottom: 0;
}

.card {
    background: var(--white);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.card h2 {
    margin-top: 0;
    font-size: 19px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    font-size: 13px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border);
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}

input:focus, textarea:focus {
    border-color: var(--primary);
}

textarea {
    resize: vertical;
    min-height: 80px;
}

button {
    border: none;
    border-radius: 7px;
    padding: 11px 17px;
    cursor: pointer;
    font-weight: bold;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-dark);
}

.btn-delete {
    background: #fdebea;
    color: var(--danger);
}

.actions {
    margin-top: 20px;
    display: flex;
    justify-content: flex-end;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    text-align: left;
    padding: 13px;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

th {
    background: #fafafa;
    color: #555;
}

.empty {
    text-align: center;
    color: var(--muted);
    padding: 25px;
}

.counter {
    background: #f7eeee;
    color: var(--primary);
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

@media(max-width: 650px) {
    body {
        padding: 14px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }

    .card {
        padding: 17px;
    }
}
</style>
</head>

<body>
<div class="container">

    <header class="header">
        <div>
            <h1>Gestión de Citas</h1>
            <p>Registro y administración de citas</p>
        </div>
        <span class="counter" id="totalCitas">0 citas</span>
    </header>

    <section class="card">
        <h2>Registrar nueva cita</h2>

        <form id="formCita">
            <div class="form-grid">

                <div class="field">
                    <label for="cliente">Nombre del cliente</label>
                    <input type="text" id="cliente" required>
                </div>

                <div class="field">
                    <label for="cedula">Cédula</label>
                    <input type="text" id="cedula" maxlength="13" required>
                </div>

                <div class="field">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" required>
                </div>

                <div class="field">
                    <label for="asesor">Asesor responsable</label>
                    <input type="text" id="asesor" required>
                </div>

                <div class="field">
                    <label for="fecha">Fecha de la cita</label>
                    <input type="date" id="fecha" required>
                </div>

                <div class="field">
                    <label for="hora">Hora de la cita</label>
                    <input type="time" id="hora" required>
                </div>

                <div class="field full">
                    <label for="motivo">Motivo de la cita</label>
                    <textarea id="motivo" placeholder="Escriba el motivo de la cita..."></textarea>
                </div>

            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">
                    Guardar cita
                </button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Citas registradas</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Cédula</th>
                        <th>Asesor</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="listaCitas"></tbody>
            </table>
        </div>
    </section>

</div>

<script>
const STORAGE_KEY = 'aprobaciones_citas';

const formulario = document.getElementById('formCita');
const lista = document.getElementById('listaCitas');
const total = document.getElementById('totalCitas');

let citas = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');

function guardarLocal() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(citas));
}

function renderizarCitas() {
    lista.innerHTML = '';

    total.textContent = `${citas.length} ${citas.length === 1 ? 'cita' : 'citas'}`;

    if (citas.length === 0) {
        lista.innerHTML = `
            <tr>
                <td colspan="6" class="empty">
                    No existen citas registradas.
                </td>
            </tr>
        `;
        return;
    }

    citas.forEach(cita => {
        const fila = document.createElement('tr');

        const valores = [
            cita.cliente,
            cita.cedula,
            cita.asesor,
            cita.fecha,
            cita.hora
        ];

        valores.forEach(valor => {
            const celda = document.createElement('td');
            celda.textContent = valor || '';
            fila.appendChild(celda);
        });

        const acciones = document.createElement('td');
        const boton = document.createElement('button');

        boton.textContent = 'Eliminar';
        boton.className = 'btn-delete';
        boton.type = 'button';
        boton.addEventListener('click', () => eliminarCita(cita.id));

        acciones.appendChild(boton);
        fila.appendChild(acciones);

        lista.appendChild(fila);
    });
}

formulario.addEventListener('submit', function(e) {
    e.preventDefault();

    const cita = {
        id: Date.now().toString(),
        cliente: document.getElementById('cliente').value.trim(),
        cedula: document.getElementById('cedula').value.trim(),
        telefono: document.getElementById('telefono').value.trim(),
        asesor: document.getElementById('asesor').value.trim(),
        fecha: document.getElementById('fecha').value,
        hora: document.getElementById('hora').value,
        motivo: document.getElementById('motivo').value.trim()
    };

    citas.push(cita);
    guardarLocal();
    renderizarCitas();

    formulario.reset();
    alert('La cita se registró correctamente.');
});

function eliminarCita(id) {
    if (!confirm('¿Desea eliminar esta cita?')) return;

    citas = citas.filter(cita => cita.id !== id);

    guardarLocal();
    renderizarCitas();
}

renderizarCitas();
</script>

</body>
</html>
