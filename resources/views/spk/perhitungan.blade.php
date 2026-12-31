@extends('spk.layout')
@section('isi')
@php
$f = fn ($v) => number_format($v, 6, ',', '.');
$id = fn ($i) => [$alternatif[$i]->kode, $alternatif[$i]->nama];
$bagian = [
 '1. Matriks ternormalisasi (R)' => [$kriteria->pluck('kode')->all(), $h['r']],
 '2. Matriks terbobot (Y)' => [$kriteria->pluck('kode')->all(), $h['y']],
 '3. Solusi ideal (A+ baris pertama, A- baris kedua)' => [$kriteria->pluck('kode')->all(), [$h['plus'], $h['minus']]],
 '4. Jarak dan nilai preferensi' => [['D+', 'D-', 'V'], array_map(null, $h['dp'], $h['dn'], $h['v'])],
];
@endphp
@foreach ($bagian as $judul => [$kolom, $baris])
<div class="card"><h2>{{ $judul }}</h2><div class="w"><table>
<tr><th class="l">Kode</th><th class="l">Nama</th>@foreach ($kolom as $k)<th>{{ $k }}</th>@endforeach</tr>
@foreach ($baris as $i => $row)
@php [$kode, $nama] = str_starts_with($judul, '3') ? [$i ? 'A-' : 'A+', ''] : $id($i); @endphp
<tr><td class="l">{{ $kode }}</td><td class="l">{{ $nama }}</td>@foreach ($row as $v)<td>{{ $f($v) }}</td>@endforeach</tr>
@endforeach
</table></div></div>
@endforeach
@endsection
