var InventarioAdmin = (function () {

    function init() {
        var inputBuscar = document.getElementById("inputBuscarInventario");

        if (!inputBuscar) {
            return;
        }

        inputBuscar.addEventListener("keyup", filtrarTabla);
    }

    function filtrarTabla() {
        var input = document.getElementById("inputBuscarInventario");
        var filter = input.value.toLowerCase();
        var rows = document.querySelectorAll("#tablaInventario tbody tr.fila-producto");

        rows.forEach(function (row) {
            var text = row.textContent.toLowerCase();
            row.style.display = text.indexOf(filter) > -1 ? "" : "none";
        });
    }

    return { init: init };

})();

document.addEventListener("DOMContentLoaded", function () {
    InventarioAdmin.init();
});