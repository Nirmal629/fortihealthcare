<div>
  <div class="d-flex filter-small justify-content-between align-items-center modules-table-toolbar">
    <div class="modules-filter-left">
      @include('livewire.includes.datatable-search')

      <div class="d-flex min-250" wire:ignore>
        <select class="form-select select2" name="country" id="country">
          <option value="">Select Country</option>
          @foreach ($countries as $country)
            <option value="{{ Hashids::encode($country['id']) }}">
              {{ $country['name'] }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="modules-filter-right">
      <button id="deleteBtn" class="btn btn-sm btn-danger rounded-3" style="display: none;">
        <i class="ri-delete-bin-line me-1"></i> Delete Selected
      </button>

      @if (hasUserPermission('admin.states.create'))
        <a href="{{ route('admin.states.create') }}" id="addBtn" class="modern-btn-primary">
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
          @if (hasUserPermission('admin.states.export'))
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportStatesCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportStatesCSV(false)">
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
              'colName' => 'country_id',
              'displayName' => 'Country',
          ])

          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'name',
              'displayName' => 'State Name',
          ])
          {{-- @include('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ]) --}}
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
        @if ($locations->count() > 0)
          @foreach ($locations as $location)
            @php $hashedID = Hashids::encode($location->id); @endphp
            <tr id="row_{{ $hashedID }}">
              <td>
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="check_{{ $hashedID }}">
                  <label class="form-check-label"></label>
                </div>
              </td>
              <td class="">{{ $serialNumber++ }}</td>
              <td class="table-action ">
                <div class="d-flex">
                  <a href="{{ route('admin.states.edit', $hashedID) }}" class="action-icon text-info" title="Edit">
                    <i class="ri-pencil-line"></i></a>
                  <a href="javascript: void(0);" class="action-icon text-danger" title="Remove"
                    onclick="deleteRecord('{{ $hashedID }}')"> <i class="ri-delete-bin-line"></i></a>
                </div>
              </td>
              <td class="">{{ $location->country->name }} ({{ $location->country->code }})</td>
              <td class="">{{ $location->name }}</td>
              {{-- <td class="">
                <div class="actinact">
                  <span class="badge badge-{{ $location->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $location->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    role="button" tabindex="0"
                    onclick="changeStatus('{{ $hashedID }}')">{{ $location->status ? 'Active' : 'Inactive' }}</span>
                </div>
              </td> --}}
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $location->created_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $location->created_by ? userNameById('admin', $location->created_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($location->created_at) }}</span>
                  </div>
                </div>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $location->updated_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $location->updated_by ? userNameById('admin', $location->updated_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($location->updated_at) }}</span>
                  </div>
                </div>
              </td>

            </tr>
          @endforeach
        @else
          <tr>
            <td colspan="8" class="">
              <div role="alert" class="alert alert-danger text-center text-danger">No States Found</div>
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
      @if ($locations->total() > 0)
        {{ $locations->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page']) }}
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
    function exportStatesCSV(filtered = false) {
      var exportUrl = "{{ route('admin.states.export') }}";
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

    $('#country').select2({
      placeholder: 'Filter by Country',
      allowClear: true,
      width: '100%',
    });

    $('#country').on('change', function() {
      var countryId = $(this).val();
      Livewire.dispatch('countryChangedComponent', [countryId]);
    });

    function changeStatus(id) {
      url = `{{ route('admin.states.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.states.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.states.delete.multiple') }}`);
    });
  </script>
@endpush
