<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Services\Topsis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpkController extends Controller
{
    public function halaman(Topsis $topsis, string $halaman = 'dashboard')
    {
        $alternatif = Alternative::orderBy('id')->get();
        $kriteria = Criterion::orderBy('id')->get();

        $lengkap = $kriteria->count() === 6;
        $adaAlternatif = $alternatif->isNotEmpty();

        $contoh = $adaAlternatif
            && $alternatif->every(fn ($a) => (bool) $a->contoh);

        $h = [
            'r' => [],
            'y' => [],
            'plus' => [],
            'minus' => [],
            'dp' => [],
            'dn' => [],
            'v' => [],
        ];

        $rank = [];

        if ($lengkap && $adaAlternatif) {
            $matriks = $alternatif->map(function ($a) {
                return array_map(
                    fn ($i) => (float) $a["c$i"],
                    range(1, 6)
                );
            })->all();

            $bobot = $kriteria
                ->pluck('bobot')
                ->map(fn ($b) => (float) $b)
                ->all();

            $jenis = $kriteria
                ->pluck('jenis')
                ->all();

            $h = $topsis->hitung(
                $matriks,
                $bobot,
                $jenis,
                $contoh
            );

            // Prioritas penanganan:
            // Nilai V terkecil menjadi prioritas tertinggi.
            $rank = $h['v'];
            asort($rank);
        }

        return view(
            "spk.$halaman",
            compact(
                'alternatif',
                'kriteria',
                'contoh',
                'h',
                'rank',
                'lengkap',
                'adaAlternatif'
            )
        );
    }

    public function bobot(Request $request)
    {
        $data = $request->validate([
            'bobot' => 'required|array|size:6',
            'bobot.*' => 'required|numeric|min:0|max:100',
        ]);

        $kriteria = Criterion::orderBy('id')->get();

        if ($kriteria->count() !== 6) {
            return back()->withErrors([
                'bobot' => 'Jumlah kriteria harus tepat enam.',
            ]);
        }

        $idKriteria = $kriteria
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $idInput = array_map('strval', array_keys($data['bobot']));

        sort($idKriteria);
        sort($idInput);

        if ($idKriteria !== $idInput) {
            return back()->withErrors([
                'bobot' => 'Data bobot tidak lengkap atau tidak valid.',
            ]);
        }

        $total = array_sum($data['bobot']);

        if (abs($total - 100) > 0.01) {
            return back()->withErrors([
                'bobot' => 'Total bobot harus tepat 100%.',
            ]);
        }

        DB::transaction(function () use ($data, $kriteria) {
            foreach ($kriteria as $k) {
                Criterion::whereKey($k->id)->update([
                    'bobot' => $data['bobot'][$k->id],
                ]);
            }

            Alternative::query()->update([
                'contoh' => false,
            ]);
        });

        return back()->with(
            'ok',
            'Bobot berhasil disimpan.'
        );
    }

    public function impor(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $baris = file(
            $request->file('file')->getRealPath(),
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if (!$baris || count($baris) < 3) {
            return back()->withErrors([
                'file' => 'File CSV harus memiliki judul dan minimal dua data.',
            ]);
        }

        $judul = array_shift($baris);

        $pemisah = str_contains($judul, ';')
            ? ';'
            : (str_contains($judul, "\t") ? "\t" : ',');

        $data = [];

        foreach ($baris as $i => $b) {
            $p = array_map(
                'trim',
                str_getcsv($b, $pemisah, '"', '')
            );

            if (count($p) < 8) {
                return back()->withErrors([
                    'file' => 'Format salah pada baris ' . ($i + 2) . '.',
                ]);
            }

            $x = array_slice($p, 2, 6);

            $x = array_map(
                fn ($v) => str_replace(',', '.', $v),
                $x
            );

            if (
                count($x) !== 6 ||
                count(array_filter($x, 'is_numeric')) !== 6
            ) {
                return back()->withErrors([
                    'file' => 'Nilai kriteria tidak valid pada baris ' . ($i + 2) . '.',
                ]);
            }

            $data[] = [
                'kode' => 'A' . ($i + 1),
                'provinsi' => $p[0],
                'nama' => $p[1],
                'c1' => (float) $x[0],
                'c2' => (float) $x[1],
                'c3' => (float) $x[2],
                'c4' => (float) $x[3],
                'c5' => (float) $x[4],
                'c6' => (float) $x[5],
                'contoh' => false,
            ];
        }

        if (count($data) < 2) {
            return back()->withErrors([
                'file' => 'Data alternatif minimal dua baris.',
            ]);
        }

        DB::transaction(function () use ($data) {
            Alternative::query()->delete();

            foreach (array_chunk($data, 200) as $bagian) {
                Alternative::insert($bagian);
            }
        });

        return back()->with(
            'ok',
            count($data) . ' data berhasil diimpor.'
        );
    }
}
