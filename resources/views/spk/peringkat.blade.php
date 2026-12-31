@extends('spk.layout')

@section('isi')

@php
    $urut = [];

    foreach (array_keys($rank) as $n => $i) {
        $urut[$n + 1] = $i;
    }
@endphp

<div class="card">
    <h2>Perangkingan Alternatif</h2>

    <p>
        Pemeringkatan dilakukan berdasarkan nilai preferensi TOPSIS
        dari yang terkecil hingga terbesar.
    </p>

    @include('spk.tabel-rank', ['daftar' => $urut])
</div>

@if (!empty($urut))
    <div class="card">
        <h2>Kesimpulan</h2>

        <p>
            Berdasarkan hasil perhitungan metode TOPSIS,
            Kabupaten/Kota
            <b>{{ $alternatif[$urut[1]]->nama }}</b>,
            Provinsi
            <b>{{ $alternatif[$urut[1]]->provinsi }}</b>,
            menempati prioritas penanganan tertinggi dengan nilai
            preferensi sebesar
            <b>{{ number_format($h['v'][$urut[1]], 6, ',', '.') }}</b>.
        </p>

        <p>
            Semakin kecil nilai preferensi (V), semakin dekat
            alternatif dengan solusi ideal negatif. Oleh karena itu,
            alternatif dengan nilai V terkecil ditempatkan pada
            prioritas penanganan tertinggi.
        </p>
    </div>
@endif

@endsection
