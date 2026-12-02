<th style="cursor: pointer;" wire:click="sortByCol('{{ $colName }}')">
  <div class="d-flex align-items-center justify-content-between">
    <span>{{ $displayName }}</span>
    @if ($sortColumn != $colName)
      <i class="ri-arrow-up-down-line ms-1 text-muted" style="font-size: 14px; opacity: 0.5;"></i>
    @elseif($sortDirection == 'ASC')
      <i class="ri-arrow-up-line ms-1 text-primary" style="font-size: 14px; font-weight: bold;"></i>
    @else
      <i class="ri-arrow-down-line ms-1 text-primary" style="font-size: 14px; font-weight: bold;"></i>
    @endif
  </div>
</th>
