@if ($errors->any())
    <div role="alert" style="color: #b91c1c; border: 1px solid #f87171; padding: 10px; margin-bottom: 12px;">
        <strong>Terjadi kesalahan input:</strong>
        <ul style="margin: 6px 0 0 18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif