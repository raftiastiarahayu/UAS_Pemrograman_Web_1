document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("btnPdf").addEventListener("click", function () {
        window.location.href = "export_pdf.php";
    });

    document.getElementById("btnExcel").addEventListener("click", function () {
        window.location.href = "export_excel.php";
    });
});
