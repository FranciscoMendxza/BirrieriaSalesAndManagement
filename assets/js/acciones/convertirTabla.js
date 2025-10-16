document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("exportar-venta").onclick = function() {
    const tabla = document.getElementById("tabla-venta").cloneNode(true);
    tabla.querySelectorAll("a.btn").forEach(btn => btn.remove());
    var opt = {
        margin:       1,
        filename:     'venta del ' + new Date().toISOString().slice(0, 10) + '.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().from(tabla).set(opt).save();
}
});

