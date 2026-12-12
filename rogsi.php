<?php require_once __DIR__ . '/includes/bootstrap.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CARTA DE PREAPROBACIÓN</title>

<script src="assets/js/pdf-loader.js?v=3"></script>

<link rel="stylesheet" href="assets/css/rogsi.css?v=4">
<link rel="stylesheet" href="assets/css/modulos.css?v=1"></head>

<body>

<div class="alerta topbar">
  <span>Uso exclusivo · Todos los derechos reservados</span>
  
</div>

<div class="card">

<div class="header">
<h1>CARTA DE PREAPROBACIÓN</h1>
<!--<p>Sistema profesional de generación de documentos financieros</p>-->
</div>

<div class="contenido">

<div class="grid">

<div class="campo">
<label>Fecha</label>
<input id="fecha" readonly>
</div>


<div class="campo">
<label>Cliente</label>
<input id="cliente">
</div>

<div class="campo">
<label>Cédula</label>
<input id="cedula">
</div>

<div class="campo">
<label>Ciudad</label>
<input id="ciudad">
</div>

<div class="campo">
<label>Estado civil</label>
<select id="estadoCivil">
<option>Soltero/a</option>
<option>Casado/a</option>
<option>Divorciado/a</option>
<option>Viudo/a</option>
</select>
</div>

<div class="campo">
<label>Actividad</label>
<select id="actividad">
<option>Dependiente</option>
<option>Independiente</option>
</select>
</div>

<div class="campo">
<label>Forma de notificación</label>
<select id="formaRecepcion">
<option>Digital, correo electrónico</option>
<option>Presencial</option>
</select>
</div>

<div class="campo">
<label>Tipo de crédito</label>
<select id="tipoCredito">
<option>Consumo</option>
<option>Vehicular</option>
<option>Hipotecario</option>
<option>Microcrédito</option>
<option>Empresarial</option>
<option>Educativo</option>
<option>Salud</option>
<option>Productivo</option>
<option>Comercial</option>
<option>Unificación de Deudas</option>
<option>Inversión</option>
<option>Libre Inversión</option>
</select>
</div>

<div class="campo">
<label>Modalidad de monto</label>
<select id="modalidadMonto">
<option value="tabla">Opción 1: Seleccionar monto preestablecido</option>
<option value="manual">Opción 2: Ingresar monto manualmente</option>
</select>
</div>

<div class="campo" id="contenedorMontoTabla">
<label>Monto preestablecido (máximo $60.000)</label>
<select id="monto">

<option value="">Seleccione</option>

<option value="3000">$3.000</option>
<option value="5000">$5.000</option>
<option value="6000">$6.000</option>
<option value="7000">$7.000</option>
<option value="8000">$8.000</option>
<option value="10000">$10.000</option>
<option value="12000">$12.000</option>
<option value="15000">$15.000</option>
<option value="18000">$18.000</option>
<option value="20000">$20.000</option>
<option value="22000">$22.000</option>
<option value="25000">$25.000</option>
<option value="27000">$27.000</option>
<option value="28000">$28.000</option>
<option value="30000">$30.000</option>
<option value="32000">$32.000</option>
<option value="35000">$35.000</option>
<option value="38000">$38.000</option>
<option value="40000">$40.000</option>
<option value="43000">$43.000</option>
<option value="45000">$45.000</option>
<option value="48000">$48.000</option>
<option value="50000">$50.000</option>
<option value="55000">$55.000</option>
<option value="60000">$60.000</option>

</select>
</div>

<div class="campo" id="contenedorMontoManual" style="display:none;">
<label>Monto manual (cualquier cantidad)</label>
<input id="montoManual" type="number" min="0.01" step="any" placeholder="Ingrese cualquier monto, sin límite máximo">
</div>

<div class="campo">
<label>Plazo</label>
<select id="plazo">
<option value="">Seleccione</option>
<option value="24">24 meses</option>
<option value="36">36 meses</option>
<option value="48">48 meses</option>
<option value="60">60 meses</option>
<option value="72">72 meses</option>
<option value="84">84 meses</option>
</select>
</div>

</div>

<div id="ayudaModalidad" class="ayuda-modalidad">
  <p><strong>Preestablecido:</strong> cuota, garantía e interés se calculan con la tabla vigente.</p>
  <p><strong>Manual:</strong> ingrese monto, cuota, garantía e interés. El plazo se selecciona de la lista.</p>
  <div id="estadoModalidad"><strong>Modalidad:</strong> monto preestablecido.</div>
</div>

<div class="titulo-seccion">
Detalle Financiero
</div>

<div class="grid">

<div class="campo">
<label>Garantía</label>
<input id="garantia" type="number" min="0" step="any" readonly placeholder="Se calcula automáticamente">
</div>

<div class="campo">
<label>Cuota</label>
<input id="cuota" type="number" min="0.01" step="any" readonly placeholder="Se calcula automáticamente">
</div>

<div class="campo">
<label>Interés (%)</label>
<input id="interes" type="number" min="0" step="0.01" readonly placeholder="Porcentaje de interés">
</div>

</div>

<div class="acciones">
  <button type="button" class="secundario" onclick="nuevaCarta()">＋ NUEVA CARTA</button>
  <button type="button" class="secundario" onclick="activarEdicion()">✎ EDITAR</button>
  <button type="button" class="verde" onclick="generarPDF('vista')">VISTA PREVIA</button>
  <button type="button" onclick="generarPDF('descargar')">DESCARGAR PDF</button>
</div>

</div>
</div>

<script src="assets/js/rogsi.js?v=7"></script>
    
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
