import { statusListener } from "../../utils/Listeners.js"



const clearSearchBtn = document.getElementById('clear-search');

clearSearchBtn.addEventListener('click', function () {
   window.location.href = '/sales';
});


document.addEventListener('DOMContentLoaded', function () {
   statusListener();


   // Función para copiar filtros al formulario de reporte
   function copyFiltersToReportForm() {
      const filterForm = document.getElementById('filterForm');
      const reportForm = document.getElementById('reportForm');

      // Copiar todos los valores de filtros
      document.getElementById('report_search').value = filterForm.querySelector('[name="search"]').value || '';
      document.getElementById('report_client').value = filterForm.querySelector('[name="client"]').value || '';
      document.getElementById('report_status').value = filterForm.querySelector('[name="status"]').value || '';
      document.getElementById('report_year').value = filterForm.querySelector('[name="year"]').value || '';
      document.getElementById('report_month').value = filterForm.querySelector('[name="month"]').value || '';
   }

   // Generar PDF para descargar
   document.getElementById('generatePdfReport').addEventListener('click', function () {
      copyFiltersToReportForm();
      document.getElementById('report_format').value = 'download';
      document.getElementById('reportForm').submit();
   });

   // Ver PDF en navegador
   document.getElementById('viewPdfReport').addEventListener('click', function () {
      copyFiltersToReportForm();
      document.getElementById('report_format').value = 'view';
      document.getElementById('reportForm').submit();
   });

   // Limpiar filtros
   document.getElementById('clear-search').addEventListener('click', function () {
      window.location.href = "{{ route('sales') }}";
   });

   // Actualizar contadores cuando se aplican filtros
   const filterInputs = document.querySelectorAll('#filterForm input, #filterForm select');
   filterInputs.forEach(input => {
      input.addEventListener('change', function () {
         // Opcional: mostrar indicador visual de que hay filtros aplicados
         const hasFilters = Array.from(filterInputs).some(inp => inp.value !== '');
         const filterBadge = document.querySelector('.badge.bg-info');

         if (hasFilters && !filterBadge) {
            const badge = document.createElement('span');
            badge.className = 'badge bg-info';
            badge.textContent = 'Filtros pendientes';
            document.querySelector('.data-table-header .d-flex').appendChild(badge);
         }
      });
   });
});

