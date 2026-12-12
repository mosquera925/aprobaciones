let datosCalculoAPI = null;
let solicitudCalculo = 0;
let ultimaVistaPDF = null;

function activarEdicion(){
    document.body.classList.remove("modo-vista");
    document.querySelector(".contenido").scrollIntoView({behavior:"smooth",block:"start"});
    const primerCampo = document.getElementById("cliente");
    if(primerCampo) primerCampo.focus();
}

async function nuevaCarta(){
    const confirmacion = await Swal.fire({
        icon: "question",
        title: "¿Iniciar una carta nueva?",
        text: "Se limpiarán los datos actuales del formulario.",
        showCancelButton: true,
        confirmButtonText: "Sí, limpiar formulario",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#8f342b",
        cancelButtonColor: "#66736a",
        background: "#fffaf0",
        color: "#392e27",
        reverseButtons: true
    });
    if (!confirmacion.isConfirmed) return;
    document.querySelectorAll(".contenido input").forEach(el=>{
        if(el.id === "fecha") return;
        if(el.type === "checkbox") el.checked = false;
        else if(el.tagName === "INPUT") el.value = "";
    });
    document.getElementById("estadoCivil").selectedIndex = 0;
    document.getElementById("actividad").selectedIndex = 0;
    document.getElementById("formaRecepcion").selectedIndex = 0;
    document.getElementById("tipoCredito").selectedIndex = 0;
    document.getElementById("modalidadMonto").value = "tabla";
    document.getElementById("monto").value = "";
    document.getElementById("plazo").value = "";
    document.getElementById("contenedorMontoTabla").style.display = "flex";
    document.getElementById("contenedorMontoManual").style.display = "none";
    document.getElementById("cuota").readOnly = true;
    document.getElementById("garantia").readOnly = true;
    document.getElementById("interes").readOnly = true;
    document.getElementById("estadoModalidad").textContent = "Modalidad: monto preestablecido.";
    datosCalculoAPI = null;
    document.getElementById("fecha").value = new Date().toLocaleDateString("es-EC");
    document.body.classList.remove("modo-vista");
    document.getElementById("cliente").focus();
    window.scrollTo({top:0,behavior:"smooth"});
}


window.onload = function(){

document.getElementById("fecha").value =
new Date().toLocaleDateString("es-EC");

};
    
    // Los valores financieros se consultan desde la API PHP.
const COORDINADOR = "Sophia Zambrano";

const modalidadMonto = document.getElementById("modalidadMonto");
const contenedorMontoTabla = document.getElementById("contenedorMontoTabla");
const contenedorMontoManual = document.getElementById("contenedorMontoManual");
const ayudaModalidad = document.getElementById("ayudaModalidad");
const campoMontoManual = document.getElementById("montoManual");
const campoCuota = document.getElementById("cuota");
const campoGarantia = document.getElementById("garantia");

document.getElementById("monto").addEventListener("change", calcular);
document.getElementById("plazo").addEventListener("change", calcular);
modalidadMonto.addEventListener("change", cambiarModalidad);

function cambiarModalidad(){
    const esManual = modalidadMonto.value === "manual";

    contenedorMontoTabla.style.display = esManual ? "none" : "flex";
    contenedorMontoManual.style.display = esManual ? "flex" : "none";

    campoCuota.readOnly = !esManual;
    campoGarantia.readOnly = !esManual;
    document.getElementById("interes").readOnly = !esManual;

    campoCuota.value = "";
    campoGarantia.value = "";
    document.getElementById("interes").value = "";
    datosCalculoAPI = null;

    if(esManual){
        document.getElementById("monto").value = "";
        document.getElementById("estadoModalidad").textContent =
            "Modalidad seleccionada: Opción 2 — Monto manual.";
        campoCuota.placeholder = "Ingrese la cuota manualmente";
        campoGarantia.placeholder = "Ingrese la garantía manualmente";
        document.getElementById("interes").placeholder = "Ingrese la tasa (%) manualmente";
    }else{
        campoMontoManual.value = "";
        document.getElementById("estadoModalidad").textContent =
            "Modalidad seleccionada: Opción 1 — Monto preestablecido.";
        campoCuota.placeholder = "Se calcula automáticamente";
        campoGarantia.placeholder = "Se calcula automáticamente";
        document.getElementById("interes").placeholder = "Porcentaje de interés";
        calcular();
    }
}

async function calcular(){
    if(modalidadMonto.value === "manual") return;
    const monto=Number(document.getElementById("monto").value);
    const plazo=Number(document.getElementById("plazo").value);
    const interes=document.getElementById("interes");
    datosCalculoAPI=null; campoCuota.value=""; campoGarantia.value=""; interes.value="";
    if(!monto||!plazo) return;
    const tabla={
      3000:{24:132,36:89,48:67,60:54,72:46,84:40,garantia:369},
      5000:{24:220,36:148,48:112,60:90,72:76,84:66,garantia:409},
      6000:{24:264,36:177,48:134,60:108,72:91,84:79,garantia:479},
      7000:{24:308,36:207,48:156,60:126,72:106,84:92,garantia:539},
      8000:{24:352,36:236,48:178,60:144,72:121,84:105,garantia:609},
      10000:{24:440,36:295,48:223,60:180,72:151,84:131,garantia:799},
      12000:{24:528,36:354,48:267,60:215,72:181,84:157,garantia:939},
      15000:{24:660,36:442,48:334,60:269,72:227,84:196,garantia:1149},
      18000:{24:792,36:530,48:401,60:323,72:272,84:235,garantia:1359},
      20000:{24:880,36:589,48:445,60:359,72:302,84:261,garantia:1499},
      22000:{24:968,36:648,48:490,60:395,72:332,84:287,garantia:1549},
      25000:{24:1099,36:737,48:556,60:448,72:377,84:326,garantia:1599},
      27000:{24:1187,36:795,48:601,60:484,72:407,84:352,garantia:1719},
      28000:{24:1231,36:825,48:623,60:502,72:422,84:365,garantia:1779},
      30000:{24:1319,36:884,48:668,60:538,72:453,84:391,garantia:1899},
      32000:{24:1407,36:943,48:712,60:574,72:483,84:417,garantia:2019},
      35000:{24:1539,36:1031,48:779,60:628,72:528,84:457,garantia:2199},
      38000:{24:1671,36:1119,48:846,60:681,72:573,84:496,garantia:2379},
      40000:{24:1759,36:1178,48:890,60:717,72:603,84:522,garantia:2499},
      43000:{24:1891,36:1267,48:957,60:771,72:648,84:561,garantia:2679},
      45000:{24:1979,36:1325,48:1001,60:807,72:679,84:587,garantia:2849},
      48000:{24:2110,36:1414,48:1068,60:860,72:724,84:626,garantia:3029},
      50000:{24:2198,36:1473,48:1112,60:896,72:754,84:652,garantia:3149},
      55000:{24:2418,36:1620,48:1224,60:986,72:829,84:717,garantia:3449},
      60000:{24:2638,36:1767,48:1335,60:1075,72:905,84:782,garantia:3749}
    };
    const tasas={24:5.5,36:6,48:6.75,60:7.5,72:8.5,84:9.45};
    const fila=tabla[monto];
    if(!fila||!fila[plazo]){
      Swal.fire({icon:"warning",title:"Monto no disponible",text:"Seleccione un monto preestablecido y un plazo válido.",confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"});
      return;
    }
    datosCalculoAPI={ok:true,monto,plazo,cuota:fila[plazo],garantia:fila.garantia,interes:tasas[plazo]};
    campoCuota.value=fila[plazo]; campoGarantia.value=fila.garantia; interes.value=tasas[plazo];
}

async function generarPDF(accion = "descargar"){

    // Abrir la pestaña de vista previa inmediatamente desde el clic del usuario.
    const ventanaVista = accion === "vista" ? window.open("about:blank", "_blank") : null;
    if (accion === "vista" && !ventanaVista) {
        Swal.fire({icon:"info",title:"Vista previa bloqueada",text:"El navegador bloqueó la vista previa. Permita las ventanas emergentes para este sitio.",confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"});
        return;
    }

    const esManual = document.getElementById("modalidadMonto").value === "manual";
    const montoIngresado = esManual
        ? Number(document.getElementById("montoManual").value)
        : Number(document.getElementById("monto").value);
    const plazoIngresado = document.getElementById("plazo").value;
    const cuotaIngresada = Number(document.getElementById("cuota").value);
    const garantiaIngresada = Number(document.getElementById("garantia").value);
    const interesIngresado = Number(document.getElementById("interes").value);

    if(!Number.isFinite(montoIngresado) || montoIngresado <= 0 || (!esManual && montoIngresado > 60000)){
        Swal.fire({icon:"warning",title:"Revise el monto",text:esManual ? "Ingrese un monto manual válido, mayor que $0." : "Seleccione un monto válido de hasta $60.000.",confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"});
        if (ventanaVista) ventanaVista.close();
        return;
    }
    if(!plazoIngresado){
        Swal.fire({icon:"warning",title:"Falta el plazo",text:"Seleccione el plazo del crédito.",confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"});
        if (ventanaVista) ventanaVista.close();
        return;
    }
    if(esManual && (!Number.isFinite(cuotaIngresada) || cuotaIngresada <= 0 || !Number.isFinite(garantiaIngresada) || garantiaIngresada < 0 || document.getElementById("interes").value === "" || !Number.isFinite(interesIngresado) || interesIngresado < 0)){
        Swal.fire({icon:"warning",title:"Revise los valores",text:"En la modalidad manual, ingrese valores válidos para cuota, garantía y tasa de interés.",confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"});
        if (ventanaVista) ventanaVista.close();
        return;
    }
    if(!esManual && (!datosCalculoAPI || Number(datosCalculoAPI.monto)!==montoIngresado || Number(datosCalculoAPI.plazo)!==Number(plazoIngresado))){
        await calcular();
        if(!datosCalculoAPI || Number(datosCalculoAPI.monto)!==montoIngresado || Number(datosCalculoAPI.plazo)!==Number(plazoIngresado)){
            Swal.fire({icon:"warning",title:"Cálculo pendiente",text:"No se pudo validar el monto y plazo con el servidor. Vuelva a seleccionar los datos.",confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"}); if (ventanaVista) ventanaVista.close(); return;
        }
    }


    // Seleccionar ciudad de emisión de la carta
    const seleccionCiudad = await Swal.fire({
        title: "Ciudad de emisión",
        text: "Seleccione la ciudad desde donde se genera el documento.",
        input: "select",
        inputOptions: {
            Quito: "Quito",
            Cuenca: "Cuenca"
        },
        inputPlaceholder: "Seleccione Quito o Cuenca",
        showCancelButton: true,
        confirmButtonText: "Continuar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#8f342b",
        cancelButtonColor: "#66736a",
        background: "#fffaf0",
        color: "#392e27",
        inputValidator: valor => {
            if (!valor) {
                return "Debe seleccionar Quito o Cuenca.";
            }
        }
    });

    if (!seleccionCiudad.isConfirmed) {
        if (ventanaVista) ventanaVista.close();
        return;
    }

    const ciudadEmision = seleccionCiudad.value;


    // Seleccionar ciudad de emisión de la carta
    const seleccionCiudad = await Swal.fire({
        title: "Ciudad de emisión",
        text: "Seleccione la ciudad desde donde se genera el documento.",
        input: "select",
        inputOptions: {
            Quito: "Quito",
            Cuenca: "Cuenca"
        },
        inputPlaceholder: "Seleccione Quito o Cuenca",
        showCancelButton: true,
        confirmButtonText: "Continuar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#8f342b",
        cancelButtonColor: "#66736a",
        background: "#fffaf0",
        color: "#392e27",
        inputValidator: valor => {
            if (!valor) {
                return "Debe seleccionar Quito o Cuenca.";
            }
        }
    });

    if (!seleccionCiudad.isConfirmed) {
        if (ventanaVista) ventanaVista.close();
        return;
    }

    const ciudadEmision = seleccionCiudad.value;

    // Cargar generador PDF
    let jsPDF;
    try {
        jsPDF = await window.loadJsPDF();
    } catch (error) {
        if (ventanaVista) ventanaVista.close();
        Swal.fire({
            icon:"error",
            title:"No se pudo cargar el generador PDF",
            text:error.message,
            confirmButtonColor:"#8f342b",
            background:"#fffaf0",
            color:"#392e27"
        });
        return;
    }


    let jsPDF;
    try {
        jsPDF = await window.loadJsPDF();
    } catch (error) {
        if (ventanaVista) ventanaVista.close();
        Swal.fire({icon:"error",title:"No se pudo cargar el generador PDF",text:error.message,confirmButtonColor:"#8f342b",background:"#fffaf0",color:"#392e27"});
        return;
    }



    const pdf = new jsPDF({
        orientation: "portrait",
        unit: "mm",
        format: "a4"
    });

    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();


    /* =========================================================
       DATOS DEL FORMULARIO
    ========================================================= */

    const cliente =
        document.getElementById("cliente").value.toUpperCase();

    const coordinador = COORDINADOR;

    const cedula =
        document.getElementById("cedula").value;

    const ciudad =
        document.getElementById("ciudad").value;

    const estadoCivil =
        document.getElementById("estadoCivil").value;

    const actividad =
        document.getElementById("actividad").value;

    const forma =
        document.getElementById("formaRecepcion").value;

    const tipo =
        document.getElementById("tipoCredito").value;

    const monto =
        parseFloat(
            (document.getElementById("modalidadMonto").value === "manual"
                ? document.getElementById("montoManual").value
                : document.getElementById("monto").value) || 0
        );

    const cuota =
        parseFloat(
            document.getElementById("cuota").value || 0
        );

    const garantia =
        parseFloat(
            document.getElementById("garantia").value || 0
        );

    const interes =
        document.getElementById("interes").value.trim() + "%";

    const plazo =
        document.getElementById("plazo").value;


    /* =========================================================
       FECHA
    ========================================================= */

    const fechaActual = new Date();

    const meses = [
        "enero",
        "febrero",
        "marzo",
        "abril",
        "mayo",
        "junio",
        "julio",
        "agosto",
        "septiembre",
        "octubre",
        "noviembre",
        "diciembre"
    ];

    const fechaCompleta =
        fechaActual.getDate() +
        " de " +
        meses[fechaActual.getMonth()] +
        " de " +
        fechaActual.getFullYear();

    const fechaCorta =
        String(fechaActual.getDate()).padStart(2, "0") +
        "/" +
        String(fechaActual.getMonth() + 1).padStart(2, "0") +
        "/" +
        fechaActual.getFullYear();


    /* =========================================================
       COLORES
    ========================================================= */

    const azul = [143, 52, 43];

    const azulClaro = [
        247,
        240,
        226
    ];

    const gris = [
        90,
        90,
        90
    ];

    const grisClaro = [
        245,
        247,
        249
    ];

    const negro = [
        25,
        25,
        25
    ];

    const blanco = [
        255,
        255,
        255
    ];


    /* =========================================================
       FUNCIONES AUXILIARES
    ========================================================= */

    function tituloSeccion(texto, y){

        pdf.setDrawColor(...azul);

        pdf.setLineWidth(0.35);

        pdf.line(
            15,
            y + 4,
            pageWidth - 15,
            y + 4
        );

        pdf.setFillColor(...azul);

        const ancho =
            pdf.getTextWidth(texto) + 12;

        pdf.rect(
            15,
            y,
            Math.max(ancho, 48),
            9,
            "F"
        );

        pdf.setTextColor(...blanco);

        pdf.setFont(
            "helvetica",
            "bold"
        );

        pdf.setFontSize(9);

        pdf.text(
            texto,
            21,
            y + 6
        );

        pdf.setTextColor(...negro);

        return y + 15;
    }


    function campo(
        label,
        valor,
        x,
        y,
        ancho
    ){

        pdf.setFillColor(...grisClaro);

        pdf.setDrawColor(
            205,
            210,
            216
        );

        pdf.rect(
            x,
            y,
            ancho,
            13,
            "FD"
        );

        pdf.setFont(
            "helvetica",
            "bold"
        );

        pdf.setFontSize(7);

        pdf.setTextColor(...gris);

        pdf.text(
            label.toUpperCase(),
            x + 4,
            y + 4.5
        );

        pdf.setFont(
            "helvetica",
            "normal"
        );

        pdf.setFontSize(9);

        pdf.setTextColor(...negro);

        let texto =
            String(valor || "-");

        const lineas =
            pdf.splitTextToSize(
                texto,
                ancho - 8
            );

        pdf.text(
            lineas[0],
            x + 4,
            y + 9.5
        );
    }


    function filaTabla(
        etiqueta,
        valor,
        x,
        y,
        anchoEtiqueta,
        anchoValor
    ){

        pdf.setDrawColor(
            150,
            150,
            150
        );

        pdf.setLineWidth(0.25);

        pdf.setFillColor(
            ...azulClaro
        );

        pdf.rect(
            x,
            y,
            anchoEtiqueta,
            8,
            "FD"
        );

        pdf.rect(
            x + anchoEtiqueta,
            y,
            anchoValor,
            8
        );

        pdf.setFont(
            "helvetica",
            "bold"
        );

        pdf.setFontSize(8);

        pdf.setTextColor(...negro);

        pdf.text(
            etiqueta,
            x + 3,
            y + 5.3
        );

        pdf.setFont(
            "helvetica",
            "normal"
        );

        pdf.text(
            String(valor || "-"),
            x + anchoEtiqueta + 3,
            y + 5.3
        );
    }


    function numero(valor){

        return "$ " +
            Number(valor || 0)
            .toLocaleString(
                "es-EC",
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );
    }


    /* =========================================================
       MARCA DE AGUA
    ========================================================= */

    pdf.saveGraphicsState();

    pdf.setTextColor(
        238,
        242,
        247
    );

    pdf.setFont(
        "helvetica",
        "bold"
    );

    pdf.setFontSize(46);

    pdf.text(
        "PREAPROBADO",
        pageWidth / 2,
        pageHeight / 2,
        {
            angle: 45,
            align: "center"
        }
    );

    pdf.restoreGraphicsState();


    /* =========================================================
       ENCABEZADO
    ========================================================= */

    pdf.setFillColor(...azul);

    pdf.rect(
        0,
        0,
        pageWidth,
        29,
        "F"
    );


    /* Línea blanca decorativa */

    pdf.setFillColor(
        255,
        255,
        255
    );

    pdf.rect(
        15,
        7,
        5,
        15,
        "F"
    );


    /* Título */

    pdf.setTextColor(...blanco);

    pdf.setFont(
        "helvetica",
        "bold"
    );

    pdf.setFontSize(18);

    pdf.text(
        "CARTA DE PREAPROBACIÓN",
        25,
        15
    );


    /*
       YA NO SE COLOCA:
       DOCUMENTO DE INFORMACIÓN CREDITICIA
    */


    /* Número */

    pdf.setFontSize(7.5);

    pdf.text(
        "N.º APR-" +
        Math.floor(
            Math.random() * 9000 + 1000
        ),
        pageWidth - 18,
        12,
        {
            align: "right"
        }
    );


    /* Fecha */

    pdf.text(
        fechaCorta,
        pageWidth - 18,
        18,
        {
            align: "right"
        }
    );


    /* =========================================================
       INFORMACIÓN DEL DOCUMENTO
    ========================================================= */

    let y = 39;

    pdf.setTextColor(...negro);

    pdf.setFont(
        "helvetica",
        "normal"
    );

    pdf.setFontSize(9);

    pdf.text(
        "Quito, Ecuador, " +
        fechaCompleta,
        15,
        y
    );

    y += 9;


    /* =========================================================
       INFORMACIÓN DEL SOLICITANTE
    ========================================================= */

    pdf.setFont(
        "helvetica",
        "bold"
    );

    pdf.setFontSize(10);

    pdf.text(
        "INFORMACIÓN DEL SOLICITANTE",
        15,
        y
    );

    y += 6;


    /* =========================================================
       DATOS DEL CLIENTE
    ========================================================= */

    campo(
        "Nombre",
        cliente,
        15,
        y,
        88
    );

    campo(
        "Cédula",
        cedula,
        107,
        y,
        88
    );

    y += 16;


    campo(
        "Domicilio",
        ciudad,
        15,
        y,
        88
    );

    campo(
        "Estado civil",
        estadoCivil,
        107,
        y,
        88
    );

    y += 16;


    campo(
        "Actividad",
        actividad,
        15,
        y,
        88
    );

    campo(
        "Forma de notificación",
        forma,
        107,
        y,
        88
    );

    y += 20;


    /* =========================================================
       ESTADO DE LA SOLICITUD
    ========================================================= */

    y = tituloSeccion(
        "ESTADO DE LA SOLICITUD",
        y
    );


    pdf.setFillColor(
        ...azulClaro
    );

    pdf.setDrawColor(
        ...azul
    );

    pdf.rect(
        15,
        y,
        180,
        20,
        "FD"
    );


    pdf.setFont(
        "helvetica",
        "bold"
    );

    pdf.setFontSize(8);

    pdf.setTextColor(...gris);

    pdf.text(
        "ESTADO",
        22,
        y + 7
    );


    pdf.setFont(
        "helvetica",
        "bold"
    );

    pdf.setFontSize(13);

    pdf.setTextColor(...azul);

    pdf.text(
        "PREAPROBADO",
        22,
        y + 14
    );


    pdf.setFont(
        "helvetica",
        "normal"
    );

    pdf.setFontSize(8);

    pdf.setTextColor(...negro);

    pdf.text(
        "La solicitud cumple con los parámetros establecidos para continuar",
        82,
        y + 8
    );

    pdf.text(
        "con el proceso de formalización correspondiente.",
        82,
        y + 13
    );

    y += 28;


    /* =========================================================
       DETALLE DEL CRÉDITO
    ========================================================= */

    y = tituloSeccion(
        "DETALLES GENERALES",
        y
    );

    const anchoEtiqueta = 45;
    const anchoValor = 45;


    filaTabla(
        "TIPO DE FINANCIAMIENTO",
        tipo,
        15,
        y,
        anchoEtiqueta,
        anchoValor
    );


    filaTabla(
        "MONTO",
        numero(monto),
        105,
        y,
        anchoEtiqueta,
        anchoValor
    );

    y += 8;


    filaTabla(
        "PLAZO",
        plazo + " meses",
        15,
        y,
        anchoEtiqueta,
        anchoValor
    );


    filaTabla(
        "INTERÉS",
        interes,
        105,
        y,
        anchoEtiqueta,
        anchoValor
    );

    y += 8;


    filaTabla(
        "CUOTA",
        numero(cuota),
        15,
        y,
        anchoEtiqueta,
        anchoValor
    );


    filaTabla(
        "GARANTÍA",
        numero(garantia),
        105,
        y,
        anchoEtiqueta,
        anchoValor
    );

    y += 19;


    /* =========================================================
       CONDICIONES
    ========================================================= */

const textoCondicionesTitulo = "CONDICIONES DE PREAPROBACIÓN";

pdf.setFont("helvetica", "bold");
pdf.setFontSize(9);

const anchoCondiciones =
    pdf.getTextWidth(textoCondicionesTitulo) + 14;

pdf.setDrawColor(...azul);
pdf.setLineWidth(0.35);

pdf.line(
    15,
    y + 4,
    pageWidth - 15,
    y + 4
);

pdf.setFillColor(...azul);

pdf.rect(
    15,
    y,
    anchoCondiciones,
    9,
    "F"
);

pdf.setTextColor(...blanco);

pdf.text(
    textoCondicionesTitulo,
    22,
    y + 6
);

pdf.setTextColor(...negro);

y += 15;


pdf.setFont(
    "helvetica",
    "normal"
);

pdf.setFontSize(8.5);

pdf.setTextColor(...negro);

    pdf.setTextColor(...negro);


    const textoCondiciones = [

        "La presente preaprobación está sujeta a la validación de la documentación requerida y al cumplimiento de las condiciones correspondientes.",

         "El proceso de formalización contempla la revisión de la información proporcionada, la validación de documentos y la verificación de antecedentes penales correspondientes.",
        "La información consignada en este documento corresponde exclusivamente a los datos ingresados en la solicitud."

    ];


    textoCondiciones.forEach(
        function(texto){

            pdf.setFillColor(...azul);

            pdf.circle(
                18,
                y - 1.5,
                1,
                "F"
            );


            const lineas =
                pdf.splitTextToSize(
                    texto,
                    171
                );


            pdf.text(
                lineas,
                23,
                y
            );


            y +=
                (lineas.length * 4.2) +
                3.5;

        }
    );


    /* =========================================================
       TEXTO PERSONALIZADO DEL CLIENTE
       
       SOLO:
       - NOMBRE
       - CÉDULA
       - DOMICILIO
       VAN EN NEGRITA
    ========================================================= */

    y += 2;


    const partesTexto = [

        {
            texto: "Señor(a) ",
            bold: false
        },

        {
            texto: cliente,
            bold: true
        },

        {
            texto: ", con cédula N.º ",
            bold: false
        },

        {
            texto: cedula,
            bold: true
        },

        {
            texto: ", domiciliado(a) en ",
            bold: false
        },

        {
            texto: ciudad,
            bold: true
        },

        {
            texto: ", dispone de un plazo de 48 horas hábiles para presentar la documentación requerida y continuar con el proceso correspondiente.",
            bold: false
        }

    ];


    let xTexto = 15;

    let yTexto = y;

    const limiteDerecho =
        pageWidth - 15;


    partesTexto.forEach(
        function(parte){

            pdf.setFont(
                "helvetica",
                parte.bold
                    ? "bold"
                    : "normal"
            );

            pdf.setFontSize(8.5);


            const palabras =
                parte.texto.split(" ");


            palabras.forEach(
                function(
                    palabra,
                    index
                ){

                    let palabraFinal =
                        index <
                        palabras.length - 1
                            ? palabra + " "
                            : palabra;


                    const anchoPalabra =
                        pdf.getTextWidth(
                            palabraFinal
                        );


                    /*
                       Pasar a la siguiente línea
                       cuando ya no haya espacio.
                    */

                    if(
                        xTexto +
                        anchoPalabra >
                        limiteDerecho
                    ){

                        xTexto = 15;

                        yTexto += 4.5;

                    }


                    pdf.text(
                        palabraFinal,
                        xTexto,
                        yTexto
                    );


                    xTexto +=
                        anchoPalabra;

                }
            );

        }
    );


    // La firma comienza debajo del texto personalizado, sin subirla
    // artificialmente (eso provocaba que se montara sobre el párrafo).
    y = yTexto + 8;

    /* =========================================================
       FIRMA: posición directamente después del texto.
    ========================================================= */

    const firma = new Image();

    const firmaCargada = await new Promise(resolve => {
        let resuelto = false;

        const terminar = resultado => {
            if (resuelto) return;
            resuelto = true;
            resolve(resultado);
        };

        // Registrar los eventos antes de iniciar la carga.
        firma.onload = () => terminar(firma.naturalWidth > 0);
        firma.onerror = () => {
            console.error(
                "No se pudo cargar la firma. Verifique la ruta: firmacoordinador/firmacoordinador.png"
            );
            terminar(false);
        };

        // Ruta relativa a la ubicación de este archivo HTML.
        firma.src = "firmacoordinador/firmacoordinador.png";

        // Si ya se cargó desde caché, comprobar el resultado.
        if (firma.complete) {
            terminar(firma.naturalWidth > 0);
        }

        // Evitar que la generación del PDF quede esperando indefinidamente.
        setTimeout(() => {
            terminar(firma.complete && firma.naturalWidth > 0);
        }, 5000);
    });

    
pdf.setFont("helvetica", "normal");
pdf.setFontSize(10);
pdf.setTextColor(...negro);
pdf.text("Atentamente,", 15, y);


 // Firma ajustada: más arriba y compacta
try {
    if (firmaCargada && firma.naturalWidth > 0) {
        pdf.addImage(firma, "PNG", 15, y + 1, 42, 9);
    } else {
        console.error(
            "No se encontró la firma. Verifique que exista: firmacoordinador/firmacoordinador.png"
        );
    }
} catch (e) {
    console.error("No se pudo insertar la firma:", e);
}

// Línea horizontal debajo de la firma
const yLineaFirma = y + 12;


pdf.setDrawColor(70, 70, 70);
pdf.setLineWidth(0.35);
pdf.line(15, yLineaFirma, 72, yLineaFirma);

// Nombre del gerente
pdf.setFont("helvetica", "bold");
pdf.setFontSize(9);
pdf.setTextColor(...negro);
pdf.text(coordinador, 15, yLineaFirma + 4);

// Cargo del gerente (se conserva en su posición original)
pdf.setFont("helvetica", "normal");
pdf.setFontSize(8);
pdf.text("Gerente general", 15, yLineaFirma + 8);

// Nombre del cliente al lado derecho; el bloque del gerente no se modifica
const xClienteFirma = 115;
const anchoClienteFirma = 80;
const nombreClienteFirma = pdf.splitTextToSize(cliente || "CLIENTE", anchoClienteFirma);

pdf.setDrawColor(70, 70, 70);
pdf.setLineWidth(0.35);
pdf.line(xClienteFirma, yLineaFirma, xClienteFirma + anchoClienteFirma, yLineaFirma);

pdf.setFont("helvetica", "bold");
pdf.setFontSize(8);
pdf.setTextColor(...negro);
pdf.text(nombreClienteFirma[0], xClienteFirma + anchoClienteFirma / 2, yLineaFirma + 4, {
    align: "center"
});

pdf.setFont("helvetica", "normal");
pdf.setFontSize(7);
pdf.text("C.I. " + (cedula || ""), xClienteFirma + anchoClienteFirma / 2, yLineaFirma + 8, {
    align: "center"
});



        /* =====================================================
           QR
        ===================================================== */



       
        /* =====================================================
           PIE DE PÁGINA
        ===================================================== */

        pdf.setFillColor(...azul);


        pdf.rect(
            0,
            pageHeight - 14,
            pageWidth,
            14,
            "F"
        );


        pdf.setTextColor(...blanco);

        pdf.setFont(
            "helvetica",
            "normal"
        );

        pdf.setFontSize(7);


        /*
           DIRECCIÓN
        */

       pdf.text(
    "S. Zambrano — Firma Autorizada",
    15,
    y
);

        /*
           NÚMERO DE PÁGINA
        */

        pdf.text(
            "Página 1 de 1",
            pageWidth - 15,
            pageHeight - 6,
            {
                align: "right"
            }
        );


        /* =====================================================
           GUARDAR PDF
        ===================================================== */

        // Fecha local para que coincida con la fecha impresa en la carta.
        const fechaArchivo =
            fechaActual.getFullYear() + "-" +
            String(fechaActual.getMonth() + 1).padStart(2, "0") + "-" +
            String(fechaActual.getDate()).padStart(2, "0");

        const limpiarNombreArchivo = (valor) =>
            String(valor || "")
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/[^a-zA-Z0-9_-]+/g, "_")
                .replace(/^_+|_+$/g, "") || "SIN_DATO";

        const nombreSeguro = limpiarNombreArchivo(cliente);
        const cedulaSegura = limpiarNombreArchivo(cedula);
        const nombrePDF =
            nombreSeguro + "_" + cedulaSegura +
            "_CARTA_PREAPROBACION_" + fechaArchivo + ".pdf";

        if (accion === "vista") {
            const blobPDF = pdf.output("blob");
            const urlPDF = URL.createObjectURL(blobPDF);
            if (ultimaVistaPDF) URL.revokeObjectURL(ultimaVistaPDF);
            ultimaVistaPDF = urlPDF;
            ventanaVista.location.href = urlPDF;
        } else {
            const archivoPDF = pdf.output("blob");
            window.downloadPdfBlob(archivoPDF, nombrePDF);
        }


        /* =====================================================
           CONFIRMACIÓN
        ===================================================== */

        const nombreCliente =
            document.getElementById(
                "cliente"
            ).value;


        if(accion !== "vista" && typeof Swal !== "undefined"){

            Swal.fire({
                icon: false,
                title: "PDF generado correctamente",
                html: `
                    <div class="animacion-exito-documento" role="img" aria-label="Ilustración animada de una hoja de documento y una cara feliz">
                        <svg width="210" height="150" viewBox="0 0 210 150" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <linearGradient id="papelGradiente" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#fffdf7"/>
                                    <stop offset="1" stop-color="#f0e5d0"/>
                                </linearGradient>
                                <linearGradient id="caraGradiente" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#f7dca1"/>
                                    <stop offset="1" stop-color="#d9a84f"/>
                                </linearGradient>
                            </defs>
                            <ellipse cx="102" cy="132" rx="62" ry="7" fill="#392e27" opacity=".10"/>
                            <g class="hoja-animada" stroke-linejoin="round">
                                <path d="M45 19 Q45 15 50 15 H102 L126 39 V119 Q126 124 121 124 H50 Q45 124 45 119 Z" fill="url(#papelGradiente)" stroke="#c9b58e" stroke-width="1.5"/>
                                <path d="M102 15 V34 Q102 39 107 39 H126" fill="#e9d7b6" stroke="#c9b58e" stroke-width="1.5"/>
                                <path d="M58 53 H108 M58 65 H108 M58 77 H91" stroke="#9e8b70" stroke-width="3" stroke-linecap="round" opacity=".72"/>
                                <rect x="58" y="91" width="42" height="17" rx="3" fill="#e5eee3" stroke="#6d896c" stroke-width="1"/>
                                <path d="M67 99 L72 104 L82 94" fill="none" stroke="#42664a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <g class="cara-animada" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="139" cy="83" r="31" fill="url(#caraGradiente)" stroke="#9f7130" stroke-width="1.7"/>
                                <path d="M126 78 Q130 72 134 78 M145 78 Q149 72 153 78" fill="none" stroke="#5a4027" stroke-width="3.2"/>
                                <ellipse cx="124" cy="88" rx="5" ry="3" fill="#c86f5a" opacity=".55"/>
                                <ellipse cx="154" cy="88" rx="5" ry="3" fill="#c86f5a" opacity=".55"/>
                                <path d="M126 88 Q139 108 152 88 Q151 105 139 106 Q128 104 126 88Z" fill="#6f2825" stroke="#6f2825" stroke-width="1.4"/>
                                <path d="M131 94 Q139 98 147 94" fill="none" stroke="#fff8e8" stroke-width="3"/>
                            </g>
                            <path class="destello" d="M165 35 L168 43 L176 46 L168 49 L165 57 L162 49 L154 46 L162 43 Z" fill="#c39a4a"/>
                            <path class="destello" d="M35 72 L37 78 L43 80 L37 82 L35 88 L33 82 L27 80 L33 78 Z" fill="#8f342b"/>
                        </svg>
                    </div>
                    <p style="margin:0;color:#5d5147;line-height:1.55">
                        La carta de <strong>${nombreCliente.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}</strong> fue generada y descargada correctamente.
                    </p>
                `,
                confirmButtonText: "Continuar",
                confirmButtonColor: "#8f342b",
                background: "#fffaf0",
                color: "#392e27",
                width: 430,
                padding: "1.5rem",
                customClass: { popup: "confirmacion-profesional" }
            });

        }

}
