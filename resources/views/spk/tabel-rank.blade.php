<div class="w">
    <table>
        <tr>
            <th class="l">Peringkat</th>
            <th class="l">Provinsi</th>
            <th class="l">Kab/Kota</th>
            <th>Nilai V</th>
        </tr>

        @foreach ($daftar as $no => $i)
            <tr>
                <td class="l">{{ $no }}</td>
                <td class="l">{{ $alternatif[$i]->provinsi }}</td>
                <td class="l">{{ $alternatif[$i]->nama }}</td>
                <td>{{ number_format($h['v'][$i], 6, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
</div>