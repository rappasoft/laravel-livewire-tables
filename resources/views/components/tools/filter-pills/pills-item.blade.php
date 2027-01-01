{{-- Compatibility for published toolbars. New templates use x-livewire-tables::filter-pill. --}}
@props([
    'filterKey',
    'filterPillData',
    'shouldWatch' => $filterPillData->shouldWatchForEvents(),
    'filterPillsItemAttributes' => $filterPillData->getFilterPillsItemAttributes(),
])

@include('livewire-tables::includes.filter-pill', [
    'setupData' => $filterPillData->getPillSetupData($filterKey, (bool) $shouldWatch),
    'pillDisplayDataArray' => $filterPillData->getFilterPillDisplayDataArray(),
    'pillTitleDisplayDataArray' => $filterPillData->getFilterTitleDisplayDataArray(),
])
