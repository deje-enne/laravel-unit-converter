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