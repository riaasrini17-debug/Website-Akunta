@if(!empty($record?->image_url))

    <div>
        <p style="
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        ">
            Gambar Saat Ini
        </p>

        <img
            src="{{ $record->image_url }}"
            alt="{{ $record->title }}"
            style="
                width: 350px;
                max-width: 100%;
                height: 200px;
                object-fit: cover;
                border-radius: 12px;
                border: 1px solid #e5e7eb;
            "
        >
    </div>

@endif