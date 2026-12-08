// Aseguramos que las funciones estén disponibles globalmente
window.crear_equipo = function() {
    $('#nuevo_equipo').show();
}

window.editar_equipo = function() {
    $('#nuevo_equipo').show();
}

// Inicialización estándar de DataTables de tu plantilla (si la usas)
$(document).ready(function() {
    // Si la tabla #example existe en la vista actual
    if ($('#example').length) {
        // 💡 Comprobamos si ya está inicializada; si no, la inicializamos
        if ($.fn.DataTable.isDataTable('#example')) {
            // Si ya existe, simplemente recuperamos la instancia o la destruimos/re-creamos
            $('#example').DataTable({
                destroy: true, // Permite volver a inicializar sin lanzar el error
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
                }
            });
        } else {
            // Si es la primera vez que se lee, la inicializa normalmente
            $('#example').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
                }
            });
        }
    }
});