@extends('spk.layout')
@section('isi')
@php $urut = []; foreach (array_keys($rank) as $n => $i) $urut[$n + 1] = $i; @endphp
<div class="g">
<div class="card"><b>{{ $alternatif->count() }}</b>Alternatif dimuat</div>
<div class="card"><b>{{ $kriteria->count() }}</b>Kriteria</div>
<div class="card"><b>TOPSIS</b>Metode</div>
<div class="card"><b>{{ $urut ? $alternatif[$urut[1]]->nama : '-' }}</b>Prioritas utama</div>
</div>
<div class="card"><h2>5 prioritas tertinggi</h2>@include('spk.tabel-rank', ['daftar' => array_slice($urut, 0, 5, true)])</div>
<div class="card"><h2>5 prioritas terendah</h2>@include('spk.tabel-rank', ['daftar' => array_slice($urut, -5, null, true)])</div>
@endsection
