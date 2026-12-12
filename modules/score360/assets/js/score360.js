const $=id=>document.getElementById(id), money=n=>new Intl.NumberFormat('es-EC',{style:'currency',currency:'USD'}).format(Number(n)||0), num=id=>Number($(id).value)||0;
    
let debts=[];
    let editingId=null;
    const fields=['name','cedula','birth','phone','email','occupation','city','clientType','evalDate','score','minApprove','minReview','defaultProb','reportedInstallment','scoreSource','scoreVerified','income','expenses','monthlyDebt','newInstallment','maxDebtRatio','otherIncome','cards','cardLimit','cardBalance','lawsuit','writtenOff','currentLate','riskSource','cutoff','observations','docsChecked','consent'];
    
function dateToday(){let d=new Date();
    return new Date(d.getTime()-d.getTimezoneOffset()*60000).toISOString().slice(0,10)}$('today').textContent=new Date().toLocaleDateString('es-EC',{dateStyle:'long'});
    $('evalDate').value=dateToday();
    
function showPage(p){document.querySelectorAll('.page').forEach(x=>x.classList.toggle('active',x.id==='page-'+p));
    document.querySelectorAll('.nav').forEach(x=>x.classList.toggle('active',x.dataset.page===p));
    if(p==='report')buildReport();
    if(p==='history')renderHistory();
    }
function addDebt(d={name:'',type:'Consumo',balance:0,past:0,payment:0}){let id=crypto.randomUUID?crypto.randomUUID():String(Date.now()+Math.random());
    debts.push({...d,id});
    renderDebts();
    calculate()}
function renderDebts(){let body=$('debtTable').querySelector('tbody');
    body.innerHTML='';
    debts.forEach(d=>{let tr=document.createElement('tr');tr.innerHTML=`<td><input aria-label="Acreedor" value="${esc(d.name)}" data-id="${d.id}" data-key="name"></td><td><select data-id="${d.id}" data-key="type"><option ${d.type==='Consumo'?'selected':''}>Consumo</option><option ${d.type==='Tarjeta'?'selected':''}>Tarjeta</option><option ${d.type==='Bancaria'?'selected':''}>Bancaria</option><option ${d.type==='Cooperativa'?'selected':''}>Cooperativa</option><option ${d.type==='Servicio'?'selected':''}>Servicio</option><option ${d.type==='Otra'?'selected':''}>Otra</option></select></td><td><input type="number" min="0" step=".01" value="${d.balance}" data-id="${d.id}" data-key="balance"></td><td><input type="number" min="0" step=".01" value="${d.past}" data-id="${d.id}" data-key="past"></td><td><input type="number" min="0" step=".01" value="${d.payment}" data-id="${d.id}" data-key="payment"></td><td><button class="btn mini" onclick="removeDebt('${d.id}')">Quitar</button></td>`;body.appendChild(tr)});
    body.querySelectorAll('[data-id]').forEach(el=>el.addEventListener('input',e=>{let d=debts.find(x=>x.id===el.dataset.id);if(d){d[el.dataset.key]=['balance','past','payment'].includes(el.dataset.key)?Number(el.value)||0:el.value;calculate()}}))}
function removeDebt(id){debts=debts.filter(x=>x.id!==id);
    renderDebts();
    calculate()}function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function getCalc(){let score=num('score'),approve=num('minApprove'),review=num('minReview'),income=num('income')+num('otherIncome'),expenses=num('expenses'),monthly=num('monthlyDebt')+debts.reduce((a,d)=>a+d.payment,0),newPay=num('newInstallment')||num('reportedInstallment'),available=income-expenses-monthly,ratio=income>0?monthly/income*100:0,ratioNew=income>0?(monthly+newPay)/income*100:0,total=debts.reduce((a,d)=>a+d.balance,0),past=debts.reduce((a,d)=>a+d.past,0),cardUse=num('cardLimit')>0?num('cardBalance')/num('cardLimit')*100:0;let decision='REVISIÓN MANUAL',cls='review',reasons=[];if(score<1||score>999){reasons.push('Score fuera de la escala 1–999.')}else if(score>=approve){decision='CUMPLE UMBRAL DE SCORE';cls='approved'}else if(score<review){decision='NO CUMPLE UMBRAL DE SCORE';cls='rejected'}else reasons.push('El puntaje está en el rango de revisión definido.');if(approve<review)reasons.push('Error: el mínimo de aprobación debe ser mayor o igual al mínimo de revisión.');if(income<=0)reasons.push('No se ha registrado ingreso mensual; requiere validación manual.');else if(ratioNew>num('maxDebtRatio'))reasons.push('El endeudamiento con la nueva cuota supera el máximo configurado.');if(past>0)reasons.push('Existen valores vencidos registrados.');if($('lawsuit').value==='yes')reasons.push('Se indicó demanda judicial.');if($('writtenOff').value==='yes')reasons.push('Se indicó cartera castigada.');if($('currentLate').value==='yes')reasons.push('Se indicó mora vigente.');if(['unknown'].includes($('lawsuit').value)||$('writtenOff').value==='unknown'||$('currentLate').value==='unknown')reasons.push('Hay antecedentes no verificados.');if(approve<review||score<1||score>999){decision='DATOS POR VALIDAR';cls='neutral'}else if(past>0||$('lawsuit').value==='yes'||$('writtenOff').value==='yes'||$('currentLate').value==='yes'||ratioNew>num('maxDebtRatio')||income<=0||$('lawsuit').value==='unknown'||$('writtenOff').value==='unknown'||$('currentLate').value==='unknown'){decision='REVISIÓN MANUAL';cls='review'}else if(score<review){decision='NO CUMPLE POLÍTICA';cls='rejected'}else if(score<approve){decision='REVISIÓN MANUAL';cls='review'}else{decision='CUMPLE REGLAS CONFIGURADAS';cls='approved'}return{score,approve,review,income,expenses,monthly,newPay,available,ratio,ratioNew,total,past,cardUse,decision,cls,reasons}}
function calculate(){let c=getCalc();$('scoreValue').textContent=c.score||'—';$('scoreText').textContent=`Puntaje ingresado: ${c.score} de 999`;$('scoreBar').style.width=Math.max(0,Math.min(100,c.score/999*100))+'%';$('scoreCircle').style.setProperty('--deg',Math.max(0,Math.min(100,c.score/999*100))+'%');$('decisionBadge').className='decision '+c.cls;$('decisionBadge').textContent=c.decision;$('mIncome').textContent=money(c.income);$('mAvailable').textContent=money(c.available);$('mRatio').textContent=c.ratio.toFixed(1)+'%';$('mRatioNew').textContent=c.ratioNew.toFixed(1)+'%';$('capacityText').className='decision '+(c.income>0&&c.ratioNew<=num('maxDebtRatio')?'approved':'review');$('capacityText').textContent=c.income<=0?'Registre el ingreso mensual para evaluar capacidad de pago.':`Endeudamiento con nueva cuota: ${c.ratioNew.toFixed(1)}%. Máximo configurado: ${num('maxDebtRatio')}%. Disponible estimado: ${money(c.available-c.newPay)}.`;$('totalDebt').textContent=money(c.total);$('totalPastDue').textContent=money(c.past);$('cardUse').textContent=c.cardUse.toFixed(1)+'%';$('debtInstallments').textContent=money(debts.reduce((a,d)=>a+d.payment,0));}
function buildReport(){calculate();let c=getCalc();$('reportDate').textContent=$('evalDate').value||dateToday();$('rName').textContent=$('name').value||'Sin registrar';$('rCedula').textContent='Cédula: '+($('cedula').value||'—');$('rOccupation').textContent='Actividad: '+($('occupation').value||'—');$('rCity').textContent='Ciudad: '+($('city').value||'—');$('rCutoff').textContent='Corte: '+($('cutoff').value||'—');$('rSource').textContent='Fuente score: '+$('scoreSource').value;$('rScore').textContent=c.score||'—';$('rDebt').textContent=money(c.total);$('rIncome').textContent=money(c.income);$('rRatio').textContent=c.ratioNew.toFixed(1)+'%';$('rAvailable').textContent=money(c.available);$('rNewPayment').textContent=money(c.newPay);$('rPastDue').textContent=money(c.past);$('rCardUse').textContent=c.cardUse.toFixed(1)+'%';$('finalDecision').className='decision '+c.cls;$('finalDecision').textContent=c.decision;$('decisionReason').textContent=c.reasons.length?c.reasons.join(' '):'No se detectaron alertas dentro de los parámetros registrados. Verifique siempre la documentación y la política interna.';$('riskList').innerHTML=[['Score verificado',$('scoreVerified').checked?'Sí':'No'],['Documentos revisados',$('docsChecked').checked?'Sí':'No'],['Autorización/base legal',$('consent').checked?'Marcada':'No marcada'],['Demanda judicial',$('lawsuit').selectedOptions[0].text],['Cartera castigada',$('writtenOff').selectedOptions[0].text],['Mora vigente',$('currentLate').selectedOptions[0].text],['Probabilidad de mora',$('defaultProb').value?$('defaultProb').value+'%':'No ingresada']].map(x=>`<div class="history-item"><span>${x[0]}</span><b>${x[1]}</b></div>`).join('');$('rDebtRows').innerHTML=debts.length?debts.map(d=>`<tr><td>${esc(d.name||'—')}</td><td>${esc(d.type)}</td><td>${money(d.balance)}</td><td>${money(d.past)}</td><td>${money(d.payment)}</td></tr>`).join(''):'<tr><td colspan="5">Sin obligaciones registradas</td></tr>';$('rObservations').textContent=$('observations').value||'Sin observaciones.'}
function snapshot(){let data={};fields.forEach(k=>{let el=$(k);data[k]=el.type==='checkbox'?el.checked:el.value});data.debts=debts;return data}function applyData(d){fields.forEach(k=>{if(d[k]!==undefined){let el=$(k);if(el.type==='checkbox')el.checked=!!d[k];else el.value=d[k]}});debts=Array.isArray(d.debts)?d.debts:[];renderDebts();calculate()}
function saveEvaluation(){if(!$('name').value.trim()||!$('cedula').value.trim()){alert('Ingrese nombres y cédula antes de guardar.');showPage('client');return}let arr=JSON.parse(localStorage.getItem('c360_history')||'[]'),id=editingId||String(Date.now()),data=snapshot();data.id=id;data.savedAt=new Date().toISOString();let ix=arr.findIndex(x=>x.id===id);if(ix>=0)arr[ix]=data;else arr.unshift(data);localStorage.setItem('c360_history',JSON.stringify(arr));editingId=id;alert('Evaluación guardada en este navegador.');renderHistory()}
function renderHistory(){let arr=JSON.parse(localStorage.getItem('c360_history')||'[]');$('historyList').innerHTML=arr.length?arr.map(x=>`<div class="history-item"><div><b>${esc(x.name)}</b><div class="muted">C.I. ${esc(x.cedula)} · ${new Date(x.savedAt).toLocaleString('es-EC')}</div></div><div class="row-actions"><button class="btn mini" onclick="loadEvaluation('${x.id}')">Abrir</button><button class="btn mini" onclick="deleteEvaluation('${x.id}')">Eliminar</button></div></div>`).join(''):'<p class="muted">Todavía no hay evaluaciones guardadas.</p>'}
function loadEvaluation(id){let x=JSON.parse(localStorage.getItem('c360_history')||'[]').find(a=>a.id===id);if(x){applyData(x);editingId=id;showPage('client')}}function deleteEvaluation(id){if(!confirm('¿Eliminar esta evaluación guardada?'))return;let a=JSON.parse(localStorage.getItem('c360_history')||'[]').filter(x=>x.id!==id);localStorage.setItem('c360_history',JSON.stringify(a));renderHistory()}
function newEvaluation(){if(!confirm('¿Iniciar una evaluación nueva? Guarda primero los cambios actuales si los necesitas.'))return;fields.forEach(k=>{let e=$(k);if(e.type==='checkbox')e.checked=false;else e.value=''});$('clientType').value='Persona natural';$('evalDate').value=dateToday();$('score').value=650;$('minApprove').value=700;$('minReview').value=600;$('maxDebtRatio').value=40;$('scoreSource').value='Dato ingresado por operador';['income','expenses','monthlyDebt','newInstallment','otherIncome','cards','cardLimit','cardBalance'].forEach(k=>$(k).value=0);['lawsuit','writtenOff','currentLate'].forEach(k=>$(k).value='no');debts=[];editingId=null;// Recalcular en tiempo real al modificar cualquier dato de evaluación.
document.querySelectorAll('#page-client input, #page-client select, #page-score input, #page-score select, #page-finance input, #page-debts input, #page-debts select, #page-risks input, #page-risks select').forEach(el=>{
    if(el.closest('#debtTable')) return;
    el.addEventListener('input', calculate);
    el.addEventListener('change', calculate);
});
// Validación de umbrales para evitar resultados inconsistentes.
['score','minApprove','minReview','maxDebtRatio'].forEach(id=>{
    $(id).addEventListener('change',()=>{
        const score = num('score'), minA = num('minApprove'), minR = num('minReview'), maxR = num('maxDebtRatio');
        if(score < 1 || score > 999) $(id==='score'?'score':'score').setCustomValidity('El score debe estar entre 1 y 999.');
        else $('score').setCustomValidity('');
        if(minA < minR) $('minApprove').setCustomValidity('El mínimo de aprobación debe ser mayor o igual al mínimo de revisión.');
        else $('minApprove').setCustomValidity('');
        if(maxR < 1 || maxR > 100) $('maxDebtRatio').setCustomValidity('Ingrese un porcentaje entre 1 y 100.');
        else $('maxDebtRatio').setCustomValidity('');
        calculate();
    });
});
renderDebts();calculate();showPage('client')}
async function printReport() {
    buildReport();
    const clientName = $('name').value.trim();
    const clientCedula = $('cedula').value.trim();
    if (!clientName || !clientCedula) {
        alert('Ingrese nombres y cédula antes de generar el informe.');
        showPage('client');
        return;
    }
    try {
        const jsPDF = await window.loadJsPDF();
        const c = getCalc();
        const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 15;
        let y = 18;
        const today = new Date();
        const iso = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
        const fullDate = today.toLocaleDateString('es-EC', { day:'numeric', month:'long', year:'numeric' });
        const safe = value => safeFilePart(value);
        const line = (label, value) => {
            const text = `${label}: ${value ?? '—'}`;
            const lines = pdf.splitTextToSize(text, pageWidth - margin * 2);
            if (y + lines.length * 5.5 > pageHeight - 18) { pdf.addPage(); y = 18; }
            pdf.text(lines, margin, y); y += lines.length * 5.5;
        };
        const section = title => {
            if (y > pageHeight - 28) { pdf.addPage(); y = 18; }
            y += 3; pdf.setFillColor(18, 62, 105); pdf.rect(margin, y-5, pageWidth-margin*2, 8, 'F');
            pdf.setTextColor(255,255,255); pdf.setFont('helvetica','bold'); pdf.setFontSize(9);
            pdf.text(title.toUpperCase(), margin+2, y); y += 8; pdf.setTextColor(25,35,45); pdf.setFont('helvetica','normal'); pdf.setFontSize(9);
        };
        pdf.setFillColor(18,62,105); pdf.rect(0,0,pageWidth,27,'F');
        pdf.setTextColor(255,255,255); pdf.setFont('helvetica','bold'); pdf.setFontSize(16);
        pdf.text('INFORME DE EVALUACIÓN CREDITICIA', margin, 13);
        pdf.setFont('helvetica','normal'); pdf.setFontSize(9); pdf.text(`CREDIT 360 ECUADOR · ${fullDate}`, margin, 20);
        pdf.setTextColor(25,35,45); y=37;
        section('1. Datos del cliente');
        line('Nombre completo', clientName); line('Cédula', clientCedula); line('Fecha de nacimiento', $('birth').value);
        line('Teléfono', $('phone').value); line('Correo', $('email').value); line('Actividad económica', $('occupation').value);
        line('Ciudad', $('city').value); line('Tipo de cliente', $('clientType').value);
        section('2. Resultado de evaluación');
        line('Fecha de evaluación', $('evalDate').value || iso); line('Score ingresado', `${c.score} / 999`);
        line('Mínimo de aprobación', c.approve); line('Mínimo de revisión', c.review); line('Decisión', c.decision);
        line('Fuente del score', $('scoreSource').value); line('Score verificado', $('scoreVerified').checked ? 'Sí' : 'No');
        section('3. Capacidad de pago');
        line('Ingresos mensuales', money(c.income)); line('Gastos mensuales', money(c.expenses));
        line('Deudas mensuales', money(c.monthly)); line('Nueva cuota', money(c.newPay));
        line('Disponible estimado', money(c.available-c.newPay)); line('Endeudamiento actual', `${c.ratio.toFixed(1)}%`);
        line('Endeudamiento con nueva cuota', `${c.ratioNew.toFixed(1)}%`); line('Máximo configurado', `${num('maxDebtRatio')}%`);
        section('4. Obligaciones registradas');
        if (!debts.length) line('Obligaciones', 'No se registraron obligaciones.');
        debts.forEach((d,i)=>{ line(`Obligación ${i+1}`, `${d.name || 'Sin acreedor'} · ${d.type}`); line('Saldo / vencido / cuota', `${money(d.balance)} / ${money(d.past)} / ${money(d.payment)}`); });
        line('Total de obligaciones', money(c.total)); line('Total vencido', money(c.past));
        section('5. Alertas y validaciones');
        line('Demanda judicial', $('lawsuit').selectedOptions[0].text); line('Cartera castigada', $('writtenOff').selectedOptions[0].text);
        line('Mora vigente', $('currentLate').selectedOptions[0].text); line('Probabilidad de mora', $('defaultProb').value ? `${$('defaultProb').value}%` : 'No ingresada');
        line('Documentos revisados', $('docsChecked').checked ? 'Sí' : 'No'); line('Autorización/base legal', $('consent').checked ? 'Marcada' : 'No marcada');
        section('6. Observaciones y conclusión');
        line('Observaciones', $('observations').value || 'Sin observaciones.');
        line('Motivo / conclusión', c.reasons.length ? c.reasons.join(' ') : 'No se detectaron alertas dentro de los parámetros registrados. Verifique la documentación y la política interna.');
        pdf.setFontSize(7); pdf.setTextColor(100,100,100);
        const pages=pdf.getNumberOfPages();
        for(let i=1;i<=pages;i++){pdf.setPage(i);pdf.text(`Documento generado el ${fullDate} · Página ${i} de ${pages}`,margin,pageHeight-8);}
        const filename = `${safe(clientName)}_${safe(clientCedula)}_INFORME_SCORE360_${iso}.pdf`;
        window.downloadPdfBlob(pdf.output('blob'), filename);
    } catch (error) {
        alert(error && error.message ? error.message : 'No fue posible generar el informe PDF.');
    }
}
function safeFilePart(value) {
    return String(value || '')
        .normalize('NFD')
        .replace(/[\\u0300-\\u036f]/g, '')
        .replace(/[^a-zA-Z0-9_-]+/g, '_')
        .replace(/^_+|_+$/g, '') || 'Sin_datos';
}

function exportHistory() {
    const data = localStorage.getItem('c360_history') || '[]';
    const clientName = $('name').value.trim();
    const clientCedula = $('cedula').value.trim();
    const fileName = `CREDIT360_${safeFilePart(clientName)}_${safeFilePart(clientCedula)}.json`;
    const blob = new Blob([data], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    link.href = url;
    link.download = fileName;
    link.click();

    URL.revokeObjectURL(url);
}function importHistory(e){let f=e.target.files[0];if(!f)return;let r=new FileReader();r.onload=()=>{try{let incoming=JSON.parse(r.result);if(!Array.isArray(incoming))throw 0;let old=JSON.parse(localStorage.getItem('c360_history')||'[]');localStorage.setItem('c360_history',JSON.stringify([...incoming,...old]));renderHistory();alert('Historial importado.')}catch{alert('El archivo no tiene un formato válido.')}};r.readAsText(f);e.target.value=''}
// Recalcular en tiempo real al modificar cualquier dato de evaluación.
document.querySelectorAll('#page-client input, #page-client select, #page-score input, #page-score select, #page-finance input, #page-debts input, #page-debts select, #page-risks input, #page-risks select').forEach(el=>{
    if(el.closest('#debtTable')) return;
    el.addEventListener('input', calculate);
    el.addEventListener('change', calculate);
});
// Validación de umbrales para evitar resultados inconsistentes.
['score','minApprove','minReview','maxDebtRatio'].forEach(id=>{
    $(id).addEventListener('change',()=>{
        const score = num('score'), minA = num('minApprove'), minR = num('minReview'), maxR = num('maxDebtRatio');
        if(score < 1 || score > 999) $(id==='score'?'score':'score').setCustomValidity('El score debe estar entre 1 y 999.');
        else $('score').setCustomValidity('');
        if(minA < minR) $('minApprove').setCustomValidity('El mínimo de aprobación debe ser mayor o igual al mínimo de revisión.');
        else $('minApprove').setCustomValidity('');
        if(maxR < 1 || maxR > 100) $('maxDebtRatio').setCustomValidity('Ingrese un porcentaje entre 1 y 100.');
        else $('maxDebtRatio').setCustomValidity('');
        calculate();
    });
});
renderDebts();calculate();
