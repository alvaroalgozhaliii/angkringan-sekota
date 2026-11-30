@php
    $jari = $ukuran === 'besar' ? 5 : 3;
@endphp
<svg viewBox="0 0 {{ $grafik['lebar'] }} {{ $grafik['tinggi'] }}" role="img" aria-label="{{ $judul }}">
    <title>{{ $judul }}</title>
    <polyline points="{{ $grafik['garis'] }}"></polyline>
    @foreach($grafik['titik'] as $titik)
        <circle cx="{{ $titik['x'] }}" cy="{{ $titik['y'] }}" r="{{ $jari }}">
            <title>{{ $titik['label'] }}: {{ $formatNilai($titik['nilai']) }}</title>
        </circle>
    @endforeach
</svg>
<span class="ringkasan-grafik-label">
    @foreach($labelTanggal as $label)
        <span>{{ $label }}</span>
    @endforeach
</span>
