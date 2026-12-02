<div>
  <div class="d-flex filter-small justify-content-between align-items-center modules-table-toolbar">
    <div class="modules-filter-left">
      @include('livewire.includes.datatable-search')

      <div class="d-flex min-200" wire:ignore>
        <select class="form-select select2" name="module_list" id="module_list">
          <option value=""></option>
          @foreach ($modules as $module)
            <option value="{{ Hashids::encode($module['id']) }}">
              {{ $module['name'] }}</option>
          @endforeach
        </select>
      </div>

      <div class="d-flex">
        <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
          <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
          <span class=""></span>
        </div>
      </div>
    </div>

    <div class="modules-filter-right">
      <button id="deleteBtn" class="btn btn-sm btn-danger rounded-3" style="display: none;">
        <i class="ri-delete-bin-line me-1"></i> Delete Selected
      </button>

      @if (hasUserPermission('admin.submodules.create'))
        <a href="{{ route('admin.submodules.create') }}" id="addBtn" class="modern-btn-primary">
          <i class="ri-add-line"></i> Add New
        </a>
      @else
        <a href="javascript:void(0);" class="modern-btn-primary disabled-link" id="addBtn">
          <i class="ri-add-line"></i> Add New
        </a>
      @endif

      <button type="button" class="modern-btn-outline" id="refresh" title="Refresh" wire:ignore>
        <i class="ri-refresh-line"></i>
      </button>

      <div class="dropdown modules-more-dropdown" wire:ignore>
        <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
          data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
          <i class="mdi mdi-dots-vertical"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
          @if (hasUserPermission('admin.submodules.export'))
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportSubmodulesCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportSubmodulesCSV(false)">
              Export All to CSV
            </a>
          @else
            <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
            <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
          @endif
        </div>
      </div>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-centered mb-0">
      <thead>
        <tr>
          <th class="sl-col">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="maincheck">
              <label class="form-check-label" for="customCheck1"></label>
            </div>
          </th>
          <th class="">Sl.</th>
          <th class="">Action</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'module_id',
              'displayName' => 'Module',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'name',
              'displayName' => 'Submodule',
          ])

          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'sequence',
              'displayName' => 'Sequence',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'created_by',
              'displayName' => 'Created By',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'updated_by',
              'displayName' => 'Updated By',
          ])
        </tr>
      </thead>
      <tbody>
        @if (count($submodules) > 0)
          @foreach ($submodules as $submodule)
            @php $hashedID = Hashids::encode($submodule->id); @endphp
            <tr id="row_{{ $hashedID }}" wire:key="submodule-{{ $hashedID }}">
              <td>
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="check_{{ $hashedID }}">
                  <label class="form-check-label"></label>
                </div>
              </td>
              <td>{{ $serialNumber++ }}</td>
              <td class="table-action ">
                <div class="d-flex">
                  <a href="{{ route('admin.submodules.edit', $hashedID) }}" class="action-icon text-info"
                    title="Edit">
                    <i class="ri-pencil-line"></i></a>
                  <a href="javascript: void(0);" class="action-icon text-danger" title="Remove"
                    onclick="deleteRecord('{{ $hashedID }}')"> <i class="ri-delete-bin-line"></i></a>
                </div>
              </td>
              <td>
                {{ $submodule->module ? $submodule->module->name : 'N/A' }}
              </td>
              <td>
                <div class="d-flex justify-content-start align-items-center">
                  <i class="{{ $submodule->icon }} font-24 me-1"></i>
                  {{ $submodule->name }}
                </div>
              </td>
              <td>{{ $submodule->sequence }}</td>
              <td>
                <span class="badge badge-{{ $submodule->status ? 'success' : 'danger' }}-lighten"
                  title="{{ $submodule->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                  role="button" tabindex="0" onclick="changeStatus('{{ $hashedID }}')">
                  {{ $submodule->status ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $submodule->created_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $submodule->created_by ? userNameById('admin', $submodule->created_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($submodule->created_at) }}</span>
                  </div>
                </div>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $submodule->updated_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $submodule->updated_by ? userNameById('admin', $submodule->updated_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($submodule->updated_at) }}</span>
                  </div>
                </div>
              </td>

            </tr>
          @endforeach
        @else
          <tr wire:key="no-submodules-found">
            <td colspan="12" class="">
              <div role="alert" class="alert alert-danger text-center text-danger">
                No SubModules Found
              </div>
            </td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>
  <div class="order-summary-table-footer">
    <div class="rows-per-page-wrap">
      <span>Rows per page</span>
      <select class="form-select rows-per-page-select w-auto" wire:model.live.delay="perPage">
        <option value="10">10</option>
        <option value="20">20</option>
        <option value="50">50</option>
        <option value="100">100</option>
      </select>
    </div>
    <div class="order-summary-pagination-wrap">
      @if ($submodules->total() > 0)
        {{ $submodules->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page']) }}
      @else
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      @endif
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    $(document).ready(function() {
      var $moduleSelect = $('#module_list');

      if ($moduleSelect.length) {
        if ($moduleSelect.hasClass('select2-hidden-accessible')) {
          $moduleSelect.select2('destroy');
        }

        $moduleSelect.select2({
          placeholder: 'Filter by Module',
          allowClear: true,
          width: '100%'
        });

        $moduleSelect.off('change.moduleFilter').on('change.moduleFilter', function() {
          var moduleId = $(this).val() || '';
          var rootEl = this.closest('[wire\\:id]');

          if (rootEl && window.Livewire && typeof window.Livewire.find === 'function') {
            var component = window.Livewire.find(rootEl.getAttribute('wire:id'));
            if (component) {
              component.call('moduleChanged', moduleId);
              return;
            }
          }

          if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            window.Livewire.dispatch('moduleChangedComponent', [moduleId]);
          }
        });
      }

      $(document).on('click', '#refresh', function() {
        if ($moduleSelect.length) {
          $moduleSelect.val('').trigger('change.select2');
        }
      });
    });

    function exportSubmodulesCSV(filtered = false) {
      var exportUrl = "{{ route('admin.submodules.export') }}";
      $.ajax({
        url: exportUrl,
        method: "GET",
        data: {
          _token: "{{ csrf_token() }}"
        },
        success: function() {
          var btn = document.getElementById('modulesMoreActions');
          var rootEl = btn ? btn.closest('[wire\\:id]') : null;
          if (rootEl && window.Livewire && typeof window.Livewire.find === 'function') {
            var component = window.Livewire.find(rootEl.getAttribute('wire:id'));
            if (component) {
              component.call('exportToCSV', filtered);
              return;
            }
          }
          if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            window.Livewire.dispatch('exportCSVComponent', [filtered]);
          }
        },
        error: function(err) {
          if (403 === err.status) {
            swalNotify("Error!", "You do not have permission to export this data.", "error");
          }
        }
      });
    }

    function changeStatus(id) {
      url = `{{ route('admin.submodules.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.submodules.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.submodules.delete.multiple') }}`);
    });
  </script>
@endpush
