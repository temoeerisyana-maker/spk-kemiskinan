@extends('spk.layout')
@section('isi')
<div class="card"><h2>Kriteria dan bobot</h2><form method="post" action="{{ route('bobot') }}">@csrf
<div class="w"><table><tr><th class="l">Kode</th><th class="l">Kriteria</th><th class="l">Jenis</th><th>Bobot (%)</th></tr>
@foreach ($kriteria as $k)<tr><td class="l">{{ $k->kode }}</td><td class="l">{{ $k->nama }}</td><td class="l">{{ ucfirst($k->jenis) }}</td>
<td><input type="number" step="0.01" min="0" max="100" name="bobot[{{ $k->id }}]" value="{{ (float) $k->bobot }}" required></td></tr>@endforeach
</table></div><p><button>Simpan bobot</button></p></form></div>
@endsection
