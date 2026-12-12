
function fechaEnLetras(iso) {
    const meses = [
        'enero', 'febrero', 'marzo', 'abril',
        'mayo', 'junio', 'julio', 'agosto',
        'septiembre', 'octubre', 'noviembre', 'diciembre'
    ];

    const p = iso.split('-');

    return parseInt(p[2], 10) + ' de ' +
        meses[parseInt(p[1], 10) - 1] +
        ' de ' + p[0];
}

async function generarPDF() {

    const nombre = document.getElementById('nombre').value.trim();
    const cedula = document.getElementById('cedula').value.trim();
    const telefono = document.getElementById('telefono').value.trim();
    const ciudad = document.getElementById('ciudad').value.trim();
    const direccion = document.getElementById('direccion').value.trim();
    const entrega = document.getElementById('entrega').value;

    if (!nombre || !cedula || !telefono || !ciudad || !direccion || !entrega) {
        alert('Complete todos los campos.');
        return;
    }

    if (!/^\d{10}$/.test(cedula)) {
        alert('La cédula debe tener 10 dígitos.');
        return;
    }

    if (!/^\d{10}$/.test(telefono)) {
        alert('El teléfono debe tener 10 dígitos.');
        return;
    }

    // Dirección seleccionada para el documento.
    const direccionesEnvio = {
        actual: entrega,
        nueva: 'Av. González Suárez y Huayna-Capac'
    };

    const direccionEnvio = direccionesEnvio[entrega] || entrega;

    let jsPDF;

    try {
        jsPDF = await window.loadJsPDF();
    } catch (error) {
        alert(error.message);
        return;
    }

    const hoy = new Date();

    const iso = hoy.getFullYear() + '-' +
        String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
        String(hoy.getDate()).padStart(2, '0');

    const fecha = fechaEnLetras(iso);

    const pdf = new jsPDF('p', 'mm', 'a4');

    const w = pdf.internal.pageSize.getWidth();
    const h = pdf.internal.pageSize.getHeight();

    pdf.setFillColor(0, 51, 102);
    pdf.rect(0, 0, w, 25, 'F');

    pdf.setTextColor(255, 255, 255);
    pdf.setFont('times', 'bold');
    pdf.setFontSize(12);
    pdf.text('M&C SOLUTIONS S.A.S', 15, 15);

    pdf.setTextColor(0, 0, 0);

    let y = 40;

    pdf.setFontSize(13);

    pdf.text([
        `SOLO EL O LA SR./SRA. ${nombre.toUpperCase()}`,
        'ES LA ÚNICA PERSONA AUTORIZADA PARA ABRIR ESTE SOBRE'
    ], w / 2, y, { align: 'center' });

    y += 18;

    pdf.setFontSize(11);
    pdf.text(
        'DOCUMENTO DE USO PERSONAL Y CONFIDENCIAL',
        w / 2,
        y,
        { align: 'center' }
    );

    y += 18;

    pdf.setFontSize(18);
    pdf.text('DOCUMENTO DE ENTREGA', w / 2, y, { align: 'center' });

    y += 25;

    pdf.setFontSize(14);
    pdf.text('DATOS DEL DESTINATARIO', 20, y);

    y += 12;

    pdf.setFontSize(12);
    pdf.setFont('times', 'normal');

    [
        ['Nombre', nombre],
        ['Cédula', cedula],
        ['Teléfono', telefono],
        ['Ciudad', ciudad]
    ].forEach(([k, v]) => {
        pdf.text(`${k}: ${v}`, 20, y);
        y += 10;
    });

    const lines = pdf.splitTextToSize(
        `Dirección: ${direccion}`,
        165
    );

    pdf.text(lines, 20, y);

    y += lines.length * 6 + 8;

    pdf.setFont('times', 'bold');

    pdf.text(
        `Tipo de entrega: ${direccionEnvio}`,
        20,
        y
    );

    y += 22;

    pdf.setFontSize(14);
    pdf.text('INFORMACIÓN DEL REMITENTE', 20, y);

    y += 12;

    pdf.setFontSize(12);
    pdf.text('M&C SOLUTIONS S.A.S', 20, y);

    y += 10;

    pdf.setFont('times', 'normal');
    pdf.text('AV. RIO AMAZONAS Y JOAQUIN PINTO', 20, y);

    pdf.setFillColor(0, 51, 102);
    pdf.rect(0, h - 18, w, 18, 'F');

    pdf.setTextColor(255, 255, 255);
    pdf.setFont('times', 'bold');

    pdf.text(
        `Quito - Ecuador, ${fecha}`,
        w / 2,
        h - 7,
        { align: 'center' }
    );

    const fileDate = iso;

    const safePart = value =>
        String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-zA-Z0-9_-]+/g, '_')
            .replace(/^_+|_+$/g, '') || 'SIN_DATO';

    window.downloadPdfBlob(
        pdf.output('blob'),
        safePart(nombre) + '_' +
        safePart(cedula) +
        '_DOCUMENTO_ENTREGA_' +
        fileDate + '.pdf'
    );
}
