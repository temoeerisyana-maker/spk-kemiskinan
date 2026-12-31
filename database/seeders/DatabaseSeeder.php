<?php
namespace Database\Seeders;

use App\Models\{Alternative, Criterion};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Persentase Penduduk Miskin (P0)', 'benefit', 25], ['Indeks Pembangunan Manusia', 'cost', 20],
            ['Akses Sanitasi Layak', 'cost', 15], ['Akses Air Minum Layak', 'cost', 15],
            ['Tingkat Pengangguran Terbuka', 'benefit', 15], ['Tingkat Partisipasi Angkatan Kerja', 'cost', 10]] as $i => [$n, $j, $b]) {
            Criterion::create(['kode' => 'C'.($i + 1), 'nama' => $n, 'jenis' => $j, 'bobot' => $b]);
        }
        $data = 'A1;Aceh;Simeulue;18.98;66.41;71.56;87.45;5.71;71.15
A2;Aceh;Aceh Singkil;20.36;69.22;69.56;78.58;8.36;62.85
A3;Aceh;Aceh Selatan;13.18;67.44;62.55;79.65;6.46;60.85
A4;Aceh;Aceh Tenggara;13.41;69.44;62.71;86.71;6.43;69.62
A5;Aceh;Aceh Timur;14.45;67.83;66.75;83.16;7.13;59.48
A510;Papua;Puncak;36.26;43.17;11.43;85.03;0.94;89.43
A511;Papua;Dogiyai;28.81;55;12.11;71.24;5.68;78.2
A512;Papua;Intan Jaya;41.66;48.34;0.36;35.01;1.43;75.75
A513;Papua;Deiyai;40.59;49.96;0;85.23;0.79;85.01
A514;Papua;Kota Jayapura;11.39;80.11;85.31;97.1;11.67;63.75';
        foreach (preg_split('/\R/', $data) as $line) {
            $p = explode(';', trim($line));
            Alternative::create(array_combine(['kode', 'provinsi', 'nama', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6'], $p) + ['contoh' => true]);
        }
    }
}
