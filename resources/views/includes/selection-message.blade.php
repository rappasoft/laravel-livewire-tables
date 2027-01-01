{{-- Escape the translated text first. Only the two fixed counter elements are markup. --}}
@php
    $message = strtr(e(__($messageKey)), [
        ':selected' => '<strong><bdi dir="ltr" x-text="selectedItems.length"></bdi></strong>',
        ':total' => '<strong><bdi dir="ltr" x-text="paginationTotalItemCount"></bdi></strong>',
    ]);
@endphp
<span dir="auto">{!! $message !!}</span>
