<?php require_once __DIR__ . '/../../includes/bootstrap.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="es">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width,initial-scale=1" name="viewport"/>
  <title>
   CREDIT 360 ECUADOR
  </title>
  <script src="../../assets/js/pdf-loader.js?v=3"></script>
  <link rel="stylesheet" href="assets/css/score360.css?v=3">
 <link rel="stylesheet" href="../../assets/css/modulos.css?v=1"></head>
 <body>
  <header>
   <div>
    <h1>
     CREDIT 360 ECUADOR
    </h1>
    <p>
     Simulador de evaluaci&oacute;n y an&aacute;lisis crediticio
    </p>
   </div>
   <div class="right">
    <span id="today">
    </span>
   </div>
  </header>
  <div class="wrap">
   <div class="toolbar">
    <button class="btn primary" onclick="newEvaluation()">
     ＋ Nueva evaluaci&oacute;n
    </button>
    <button class="btn" onclick="saveEvaluation()">
     Guardar evaluaci&oacute;n
    </button>
    <button class="btn" onclick="showPage('report')">
     Ver informe
    </button>
    <button class="btn dark" onclick="printReport()">
     Descargar / Guardar PDF
    </button>
   </div>
   <div class="layout">
    <aside class="side">
     <button class="nav active" data-page="client" onclick="showPage('client')">
      01 &middot; Cliente
     </button>
     <button class="nav" data-page="score" onclick="showPage('score')">
      02 &middot; Score y pol&iacute;tica
     </button>
     <button class="nav" data-page="finance" onclick="showPage('finance')">
      03 &middot; Capacidad de pago
     </button>
     <button class="nav" data-page="debts" onclick="showPage('debts')">
      04 &middot; Deudas y tarjetas
     </button>
     <button class="nav" data-page="risks" onclick="showPage('risks')">
      05 &middot; Alertas de riesgo
     </button>
     <button class="nav" data-page="report" onclick="showPage('report')">
      06 &middot; Resultado
     </button>
     <button class="nav" data-page="history" onclick="showPage('history')">
      07 &middot; Historial
     </button>
    </aside>
    <main class="content">
     <section class="page active" id="page-client">
      <div class="panel">
       <h2>
        Identificaci&oacute;n del cliente
       </h2>
       <div class="grid">
        <div class="field">
         <label>
          Nombres y apellidos *
         </label>
         <input id="name" placeholder="Ingrese nombres completos"/>
        </div>
        <div class="field">
         <label>
          C&eacute;dula *
         </label>
         <input id="cedula" inputmode="numeric" maxlength="10" placeholder="10 d&iacute;gitos"/>
        </div>
        <div class="field">
         <label>
          Fecha de nacimiento
         </label>
         <input id="birth" type="date"/>
        </div>
        <div class="field">
         <label>
          Tel&eacute;fono
         </label>
         <input id="phone" inputmode="tel"/>
        </div>
        <div class="field">
         <label>
          Correo electr&oacute;nico
         </label>
         <input id="email" type="email"/>
        </div>
        <div class="field">
         <label>
          Actividad / ocupaci&oacute;n
         </label>
         <input id="occupation" placeholder="Actividad econ&oacute;mica"/>
        </div>
        <div class="field">
         <label>
          Ciudad
         </label>
         <input id="city" placeholder="Ciudad"/>
        </div>
        <div class="field">
         <label>
          Tipo de cliente
         </label>
         <select id="clientType">
          <option>
           Persona natural
          </option>
          <option>
           Persona jur&iacute;dica
          </option>
         </select>
        </div>
        <div class="field">
         <label>
          Fecha de evaluaci&oacute;n
         </label>
         <input id="evalDate" type="date"/>
        </div>
       </div>
       <p class="hint">
        Los datos son ingresados por el operador. La c&eacute;dula no consulta autom&aacute;ticamente bases externas.
       </p>
      </div>
     </section>
     <section class="page" id="page-score">
      <div class="panel">
       <h2>
        Score crediticio y reglas de evaluaci&oacute;n
       </h2>
       <div class="notice">
        Los umbrales son configurables por tu negocio. No son una escala oficial de aprobaci&oacute;n de Equifax ni sustituyen el an&aacute;lisis del expediente.
       </div>
       <div class="grid">
        <div class="field">
         <label>
          Score del cliente (1&ndash;999)
         </label>
         <input id="score" max="999" min="1" oninput="calculate()" type="number" value="650"/>
        </div>
        <div class="field">
         <label>
          Score m&iacute;nimo para aprobar
         </label>
         <input id="minApprove" max="999" min="1" oninput="calculate()" type="number" value="700"/>
        </div>
        <div class="field">
         <label>
          Score m&iacute;nimo para revisi&oacute;n
         </label>
         <input id="minReview" max="999" min="1" oninput="calculate()" type="number" value="600"/>
        </div>
        <div class="field">
         <label>
          Probabilidad de mora (%) (opcional)
         </label>
         <input id="defaultProb" max="100" min="0" placeholder="Ej. 15" step="0.1" type="number"/>
        </div>
        <div class="field">
         <label>
          Cuota estimada del reporte ($)
         </label>
         <input id="reportedInstallment" min="0" oninput="calculate()" placeholder="0.00" step="0.01" type="number"/>
        </div>
        <div class="field">
         <label>
          Fuente del score
         </label>
         <select id="scoreSource">
          <option>
           Dato ingresado por operador
          </option>
          <option>
           Reporte de bur&oacute; autorizado
          </option>
          <option>
           Otra fuente documentada
          </option>
         </select>
        </div>
       </div>
       <div class="checkline">
        <input id="scoreVerified" type="checkbox"/>
        <label for="scoreVerified">
         Confirmo que el score proviene de un documento autorizado y vigente.
        </label>
       </div>
      </div>
      <div class="panel">
       <h2>
        Clasificaci&oacute;n visual del puntaje
       </h2>
       <div class="scorebox">
        <div class="scorecircle" id="scoreCircle">
         <b id="scoreValue">
          650
         </b>
        </div>
        <div style="flex:1;min-width:220px">
         <div class="bar">
          <i id="scoreBar" style="width:65%">
          </i>
         </div>
         <p class="muted" id="scoreText">
          Puntaje ingresado: 650 de 999
         </p>
         <div class="decision review" id="decisionBadge">
          REVISI&Oacute;N MANUAL
         </div>
        </div>
       </div>
      </div>
     </section>
     <section class="page" id="page-finance">
      <div class="panel">
       <h2>
        Ingresos, gastos y capacidad de pago
       </h2>
       <div class="grid">
        <div class="field">
         <label>
          Ingreso mensual neto ($)
         </label>
         <input id="income" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
        <div class="field">
         <label>
          Gastos mensuales ($)
         </label>
         <input id="expenses" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
        <div class="field">
         <label>
          Cuotas mensuales actuales ($)
         </label>
         <input id="monthlyDebt" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
        <div class="field">
         <label>
          Nueva cuota solicitada ($)
         </label>
         <input id="newInstallment" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
        <div class="field">
         <label>
          Porcentaje m&aacute;ximo de endeudamiento (%)
         </label>
         <input id="maxDebtRatio" max="100" min="1" oninput="calculate()" type="number" value="40"/>
        </div>
        <div class="field">
         <label>
          Otros ingresos comprobados ($)
         </label>
         <input id="otherIncome" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
       </div>
       <h3>
        Resultado de capacidad de pago
       </h3>
       <div class="metrics">
        <div class="metric">
         <small>
          Ingreso total
         </small>
         <strong id="mIncome">
          $0.00
         </strong>
        </div>
        <div class="metric">
         <small>
          Disponible antes de nueva cuota
         </small>
         <strong id="mAvailable">
          $0.00
         </strong>
        </div>
        <div class="metric">
         <small>
          Endeudamiento actual
         </small>
         <strong id="mRatio">
          0%
         </strong>
        </div>
        <div class="metric">
         <small>
          Endeudamiento con nueva cuota
         </small>
         <strong id="mRatioNew">
          0%
         </strong>
        </div>
       </div>
       <p class="decision neutral" id="capacityText">
        Ingrese ingresos y obligaciones para calcular.
       </p>
      </div>
     </section>
     <section class="page" id="page-debts">
      <div class="panel">
       <h2>
        Obligaciones registradas
       </h2>
       <p class="hint">
        Registre las obligaciones que constan en la documentaci&oacute;n revisada. Puede agregar o eliminar filas.
       </p>
       <div class="tablewrap">
        <table id="debtTable">
         <thead>
          <tr>
           <th>
            Entidad / acreedor
           </th>
           <th>
            Tipo
           </th>
           <th>
            Saldo ($)
           </th>
           <th>
            Vencido ($)
           </th>
           <th>
            Cuota mensual ($)
           </th>
           <th>
           </th>
          </tr>
         </thead>
         <tbody>
         </tbody>
        </table>
       </div>
       <button class="btn mini" onclick="addDebt()">
        ＋ Agregar obligaci&oacute;n
       </button>
       <h3>
        Tarjetas de cr&eacute;dito
       </h3>
       <div class="grid">
        <div class="field">
         <label>
          N&uacute;mero de tarjetas activas
         </label>
         <input id="cards" min="0" oninput="calculate()" type="number" value="0"/>
        </div>
        <div class="field">
         <label>
          Cupo total ($)
         </label>
         <input id="cardLimit" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
        <div class="field">
         <label>
          Saldo total ($)
         </label>
         <input id="cardBalance" min="0" oninput="calculate()" step="0.01" type="number" value="0"/>
        </div>
       </div>
       <div class="metrics" style="margin-top:14px">
        <div class="metric">
         <small>
          Deuda total registrada
         </small>
         <strong id="totalDebt">
          $0.00
         </strong>
        </div>
        <div class="metric">
         <small>
          Total vencido
         </small>
         <strong id="totalPastDue">
          $0.00
         </strong>
        </div>
        <div class="metric">
         <small>
          Utilizaci&oacute;n de tarjetas
         </small>
         <strong id="cardUse">
          0%
         </strong>
        </div>
        <div class="metric">
         <small>
          Cuotas registradas
         </small>
         <strong id="debtInstallments">
          $0.00
         </strong>
        </div>
       </div>
      </div>
     </section>
     <section class="page" id="page-risks">
      <div class="panel">
       <h2>
        Alertas y antecedentes de riesgo
       </h2>
       <div class="grid">
        <div class="field">
         <label>
          Demanda judicial
         </label>
         <select id="lawsuit">
          <option value="no">
           No registra
          </option>
          <option value="yes">
           S&iacute; registra
          </option>
          <option value="unknown">
           No verificado
          </option>
         </select>
        </div>
        <div class="field">
         <label>
          Cartera castigada
         </label>
         <select id="writtenOff">
          <option value="no">
           No registra
          </option>
          <option value="yes">
           S&iacute; registra
          </option>
          <option value="unknown">
           No verificado
          </option>
         </select>
        </div>
        <div class="field">
         <label>
          Mora vigente
         </label>
         <select id="currentLate">
          <option value="no">
           No registra
          </option>
          <option value="yes">
           S&iacute; registra
          </option>
          <option value="unknown">
           No verificado
          </option>
         </select>
        </div>
        <div class="field">
         <label>
          Fuente / entidad consultada
         </label>
         <input id="riskSource" placeholder="Ej. documento recibido, fecha"/>
        </div>
        <div class="field">
         <label>
          Fecha de corte del reporte
         </label>
         <input id="cutoff" type="date"/>
        </div>
        <div class="field">
         <label>
          Observaciones del analista
         </label>
         <input id="observations" placeholder="Notas y justificaci&oacute;n"/>
        </div>
       </div>
       <div class="checkline">
        <input id="docsChecked" type="checkbox"/>
        <label for="docsChecked">
         Documentaci&oacute;n de respaldo revisada.
        </label>
       </div>
       <div class="checkline">
        <input id="consent" type="checkbox"/>
        <label for="consent">
         Existe autorizaci&oacute;n/base legal para tratar estos datos crediticios.
        </label>
       </div>
      </div>
     </section>
     <section class="page" id="page-report">
      <div class="panel">
       <div style="display:flex;justify-content:space-between;gap:10px;align-items:start">
        <div>
         <h2>
          Informe de evaluaci&oacute;n crediticia
         </h2>
         <div class="muted">
          CREDIT 360 ECUADOR &middot; Uso interno
         </div>
        </div>
        <div class="pill" id="reportDate">
        </div>
       </div>
       <h3>
        Datos del cliente
       </h3>
       <div class="grid two">
        <div>
         <b id="rName">
          Sin registrar
         </b>
         <div class="muted" id="rCedula">
          C&eacute;dula: &mdash;
         </div>
         <div class="muted" id="rOccupation">
          Actividad: &mdash;
         </div>
        </div>
        <div>
         <div id="rCity">
          Ciudad: &mdash;
         </div>
         <div id="rCutoff">
          Corte: &mdash;
         </div>
         <div id="rSource">
          Fuente score: &mdash;
         </div>
        </div>
       </div>
      </div>
      <div class="metrics">
       <div class="metric">
        <small>
         Score
        </small>
        <strong id="rScore">
         &mdash;
        </strong>
        <span>
         Escala ingresada 1&ndash;999
        </span>
       </div>
       <div class="metric">
        <small>
         Deuda registrada
        </small>
        <strong id="rDebt">
         $0.00
        </strong>
       </div>
       <div class="metric">
        <small>
         Ingreso mensual
        </small>
        <strong id="rIncome">
         $0.00
        </strong>
       </div>
       <div class="metric">
        <small>
         Endeudamiento total
        </small>
        <strong id="rRatio">
         0%
        </strong>
       </div>
      </div>
      <div class="panel">
       <h2>
        Dictamen del simulador
       </h2>
       <div class="decision neutral" id="finalDecision">
        Pendiente de evaluaci&oacute;n
       </div>
       <p class="muted" id="decisionReason">
       </p>
       <h3>
        Indicadores principales
       </h3>
       <div id="riskList">
       </div>
      </div>
      <div class="panel">
       <h2>
        Resumen financiero
       </h2>
       <div class="grid two">
        <div>
         <b>
          Capacidad disponible
         </b>
         <div id="rAvailable">
          $0.00
         </div>
        </div>
        <div>
         <b>
          Cuota nueva solicitada
         </b>
         <div id="rNewPayment">
          $0.00
         </div>
        </div>
        <div>
         <b>
          Vencido registrado
         </b>
         <div id="rPastDue">
          $0.00
         </div>
        </div>
        <div>
         <b>
          Utilizaci&oacute;n tarjetas
         </b>
         <div id="rCardUse">
          0%
         </div>
        </div>
       </div>
      </div>
      <div class="panel">
       <h2>
        Detalle de obligaciones
       </h2>
       <div class="tablewrap">
        <table>
         <thead>
          <tr>
           <th>
            Acreedor
           </th>
           <th>
            Tipo
           </th>
           <th>
            Saldo
           </th>
           <th>
            Vencido
           </th>
           <th>
            Cuota
           </th>
          </tr>
         </thead>
         <tbody id="rDebtRows">
          <tr>
           <td colspan="5">
            Sin obligaciones registradas
           </td>
          </tr>
         </tbody>
        </table>
       </div>
      </div>
      <div class="panel">
       <h2>
        Observaciones
       </h2>
       <p id="rObservations">
        Sin observaciones.
       </p>
       <p class="hint">
        Este documento es una simulaci&oacute;n basada exclusivamente en la informaci&oacute;n ingresada. No representa un reporte oficial de Equifax ni una aprobaci&oacute;n bancaria. La decisi&oacute;n final corresponde a la entidad y sus pol&iacute;ticas vigentes.
       </p>
       <div class="grid two" style="margin-top:28px">
        <div>
         ____________________________
         <br/>
         Analista responsable
        </div>
        <div>
         ____________________________
         <br/>
         Firma / aprobaci&oacute;n interna
        </div>
       </div>
      </div>
     </section>
     <section class="page" id="page-history">
      <div class="panel">
       <h2>
        Historial de evaluaciones guardadas
       </h2>
       <p class="hint">
        Los registros se almacenan en este navegador y dispositivo. Exporta o imprime los informes que debas conservar.
       </p>
       <div id="historyList">
        <p class="muted">
         Todav&iacute;a no hay evaluaciones guardadas.
        </p>
       </div>
       <button class="btn" onclick="exportHistory()">
        Exportar historial JSON
       </button>
       <button class="btn" onclick="document.getElementById('importFile').click()">
        Importar historial JSON
       </button>
       <input accept="application/json" class="hidden" id="importFile" onchange="importHistory(event)" type="file"/>
      </div>
     </section>
    </main>
   </div>
   <div class="footer">
    CREDIT 360 ECUADOR &middot; Simulador interno &middot; Proteja la informaci&oacute;n personal y limite el acceso a usuarios autorizados.
   </div>
  </div>
  <script src="assets/js/score360.js?v=54"></script>
 </body>
</html>
