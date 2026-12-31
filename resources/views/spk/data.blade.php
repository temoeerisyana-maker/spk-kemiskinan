@extends('spk.layout')
@section('isi')
<div class="card"><h2>Impor data (CSV)</h2>
<form method="post" action="{{ route('impor') }}" enctype="multipart/form-data">@csrf
<input type="file" name="file" accept=".csv,.txt" required> <button>Impor</button></form>
<small>Kolom: Provinsi, Kab/Kota, P0, IPM, Sanitasi, Air Minum, TPT, TPAK. Data lama diganti.</small></div>
<div class="card"><h2>Nilai alternatif</h2><div class="w"><table>
<tr><th class="l">Kode</th><th class="l">Provinsi</th><th class="l">Kab/Kota</th>@foreach ($kriteria as $k)<th>{{ $k->kode }}</th>@endforeach</tr>
@foreach ($alternatif as $a)<tr><td class="l">{{ $a->kode }}</td><td class="l">{{ $a->provinsi }}</td><td class="l">{{ $a->nama }}</td>
@foreach (range(1, 6) as $j)<td>{{ number_format($a["c$j"], 2, ',', '.') }}</td>@endforeach</tr>@endforeach
</table></div></div>
@endsection
