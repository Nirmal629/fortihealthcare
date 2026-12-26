@once
  <script>
    window.initDashboardTableDateRange = function(elementId, sectionSelector) {
      var el = document.getElementById(elementId);
      if (!el || typeof window.jQuery === 'undefined' || !jQuery.fn.daterangepicker || typeof moment === 'undefined') {
        return;
      }

      var $el = jQuery(el);
      if ($el.data('daterangepicker')) {
        return;
      }

      function syncDate(start, end) {
        var startFormatted = null;
        var endFormatted = null;

        if (start && end) {
          $el.find('span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
          startFormatted = start.format('YYYY-MM-DD 00:00:00');
          endFormatted = end.format('YYYY-MM-DD 23:59:59');
        } else {
          $el.find('span').html('Select a Date');
        }

        var lwRoot = el.closest('[wire\\:id]');
        if (lwRoot && window.Livewire) {
          var comp = Livewire.find(lwRoot.getAttribute('wire:id'));
          if (comp) {
            comp.call('updateDateRange', startFormatted, endFormatted);
          }
        }
      }

      $el.daterangepicker({
        autoUpdateInput: false,
        maxDate: moment(),
        opens: 'left',
        locale: {
          cancelLabel: 'Clear'
        },
        ranges: {
          Today: [moment(), moment()],
          Yesterday: [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
      });

      $el.find('span').html('Select a Date');

      $el.on('apply.daterangepicker', function(ev, picker) {
        syncDate(picker.startDate, picker.endDate);
      });

      $el.on('cancel.daterangepicker', function() {
        syncDate(null, null);
      });

      if (sectionSelector) {
        var section = el.closest(sectionSelector);
        var refreshBtn = section ? section.querySelector('#refresh') : null;
        if (refreshBtn) {
          refreshBtn.addEventListener('click', function() {
            syncDate(null, null);
          });
        }
      }
    };
  </script>
@endonce

<script>
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
      if (window.initDashboardTableDateRange) {
        window.initDashboardTableDateRange(@json($elementId), @json($sectionSelector));
      }
    }, 100);
  });
</script>
