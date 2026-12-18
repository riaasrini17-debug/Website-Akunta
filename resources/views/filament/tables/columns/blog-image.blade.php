@php
    $record = $getRecord();
    $image = $record->image_url;
@endphp

<div style="
    display: flex;
    align-items: center;
    justify-content: center;
">
    @if($image)
        <img
            src="{{ $image }}"
            alt="{{ $record->title }}"
            loading="lazy"
            style="
                width: 76px;
                height: 52px;
                object-fit: cover;
                border-radius: 8px;
                border: 1px solid #e5e7eb;
            "
        >
    @else
        <span style="color: #9ca3af;">—</span>
    @endif
</div>