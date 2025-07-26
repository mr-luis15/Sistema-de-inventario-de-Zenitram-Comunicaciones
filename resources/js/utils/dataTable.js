

export function dataTable(id) {
    $(document).ready(function () {
    $($id).DataTable({
        lengthChange: false,
        pageLength: 10,
        info: false,
        language: {
            search: "",
            searchPlaceholder: "Buscar",
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-MX.json'
        }
    });
});
}
