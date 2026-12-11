<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unit Converter</title>
</head>
<body>
    <h1>Unit Converter</h1>
    <nav>
        @foreach ($categories as $key => $label)
            <a href="{{ route('converter.show', ['category' => $key]) }}">
                {{ $activeCategory === $key ? "[{$label}]" : $label }}
            </a> |
        @endforeach
    </nav>
    <hr>

    @if ($activeCategory === null)
        <p>Pilih salah satu kategori konversi di atas untuk memulai.</p>
    @else
        <h2>Kategori: {{ $categories[$activeCategory] }}</h2>

        @if ($errors->any())
            <div style="color: red;">
                <strong>Terjadi kesalahan input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('converter.convert', ['category' => $activeCategory]) }}">
            @csrf
            <div>
                <label for="value">Nilai:</label>
                <input type="text" id="value" name="value" value="{{ old('value') }}">
            </div>
            <div>
                <label for="from_unit">Dari Satuan:</label>
                <select id="from_unit" name="from_unit">
                    @foreach ($units as $unit)
                        <option value="{{ $unit }}" @selected(old('from_unit') === $unit)>
                            {{ $unitLabels[$unit] ?? $unit }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="to_unit">Ke Satuan:</label>
                <select id="to_unit" name="to_unit">
                    @foreach ($units as $unit)
                        <option value="{{ $unit }}" @selected(old('to_unit') === $unit)>
                            {{ $unitLabels[$unit] ?? $unit }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Konversi</button>
        </form>

        @if (session('conversionResult'))
            @php($res = session('conversionResult'))
            <hr>
            <div>
                <strong>Hasil Konversi:</strong>
                <p>
                    {{ $res['input_value'] }} {{ $unitLabels[$res['from_unit']] ?? $res['from_unit'] }}
                    =
                    <strong>{{ $res['formatted_result'] }} {{ $unitLabels[$res['to_unit']] ?? $res['to_unit'] }}</strong>
                </p>
            </div>
        @endif
    @endif
</body>
</html>