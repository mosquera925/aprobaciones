(function () {
  const sources = [
    'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js',
    'https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js'
  ];
  let loading = null;

  window.loadJsPDF = function () {
    if (window.jspdf && window.jspdf.jsPDF) return Promise.resolve(window.jspdf.jsPDF);
    if (loading) return loading;
    loading = new Promise((resolve, reject) => {
      let index = 0;
      const tryNext = () => {
        if (window.jspdf && window.jspdf.jsPDF) return resolve(window.jspdf.jsPDF);
        if (index >= sources.length) return reject(new Error('No fue posible cargar el generador PDF. Compruebe su conexión a Internet.'));
        const script = document.createElement('script');
        script.src = sources[index++];
        script.async = true;
        script.onload = () => window.jspdf && window.jspdf.jsPDF ? resolve(window.jspdf.jsPDF) : tryNext();
        script.onerror = tryNext;
        document.head.appendChild(script);
      };
      tryNext();
    }).catch(error => { loading = null; throw error; });
    return loading;
  };

  window.downloadPdfBlob = function (blob, filename) {
    const localHost = ['localhost', '127.0.0.1', '::1'].includes(location.hostname);
    if (!window.isSecureContext && !localHost) {
      throw new Error('Para descargar documentos de forma segura, abra el sistema usando HTTPS (https://). No utilice http://.');
    }
    if (!(blob instanceof Blob) || blob.size < 100 || blob.type !== 'application/pdf') {
      throw new Error('El PDF generado está vacío o no tiene un formato válido.');
    }
    const safeFilename = String(filename || 'documento.pdf')
      .replace(/[\\/:*?"<>|]+/g, '_')
      .replace(/[\r\n]+/g, '')
      .replace(/\s+/g, '_');
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = safeFilename.toLowerCase().endsWith('.pdf') ? safeFilename : safeFilename + '.pdf';
    link.rel = 'noopener';
    link.referrerPolicy = 'no-referrer';
    link.style.position = 'fixed';
    link.style.left = '-9999px';
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(url), 60000);
  };
})();
