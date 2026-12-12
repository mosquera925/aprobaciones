
<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento de Entrega</title>

    <script src="../../assets/js/pdf-loader.js?v=3"></script>

    <link rel="stylesheet" href="assets/css/entregas.css?v=3">
    <link rel="stylesheet" href="../../assets/css/modulos.css?v=1">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>DOCUMENTO DE ENTREGA</h1>
        <p>Generador de documentos corporativos</p>
    </div>

    <div class="formulario">

        <div class="grid">

            <div class="campo">
                <label for="nombre">Nombre Completo</label>
                <input type="text" id="nombre" autocomplete="name">
            </div>

            <div class="campo">
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" maxlength="10" inputmode="numeric">
            </div>

            <div class="campo">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" maxlength="10" inputmode="numeric">
            </div>

            <div class="campo">
                <label for="ciudad">Ciudad</label>
                <input type="text" id="ciudad">
            </div>

            <div class="campo full">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion">
            </div>

            <div class="campo full">
                <label for="entrega">Tipo de Entrega</label>

                <select id="entrega">
                    <option value="">Seleccione una opción</option>

                    <option value="Retira en oficina de Servientrega">
                        Retira en oficina de Servientrega
                    </option>

                    <option value="Recibe en su trabajo">
                        Recibe en su trabajo
                    </option>

                    <option value="Recibe en su domicilio">
                        Recibe en su domicilio
                    </option>

                    <option value="Av. González Suárez y Huayna-Capac">
                        Av. González Suárez y Huayna-Capac
                    </option>
                </select>
            </div>

        </div>

        <button class="btn" onclick="generarPDF()">
            GENERAR DOCUMENTO PDF
        </button>

    </div>

    <div class="footer">
        Sistema Corporativo de Gestión de Entregas
    </div>

</div>

<script src="assets/js/entregas.js?v=5"></script>

</body>
</html>
