<?php

namespace App\Services;

class Topsis
{
    /**
     * Perhitungan metode TOPSIS.
     *
     * @param array $x Matriks keputusan
     * @param array $bobot Bobot setiap kriteria
     * @param array $jenis Jenis kriteria: benefit atau cost
     * @param bool $contoh Parameter kompatibilitas
     */
    public function hitung(
        array $x,
        array $bobot,
        array $jenis,
        bool $contoh = false
    ): array {
        $kosong = [
            'r' => [],
            'y' => [],
            'plus' => [],
            'minus' => [],
            'dp' => [],
            'dn' => [],
            'v' => [],
        ];

        if (empty($x)) {
            return $kosong;
        }

        $jumlahKriteria = count($bobot);

        if (
            $jumlahKriteria === 0 ||
            count($jenis) !== $jumlahKriteria
        ) {
            throw new \InvalidArgumentException(
                'Jumlah bobot dan jenis kriteria tidak sesuai.'
            );
        }

        foreach ($x as $baris) {
            if (count($baris) !== $jumlahKriteria) {
                throw new \InvalidArgumentException(
                    'Jumlah kolom matriks keputusan tidak sesuai.'
                );
            }
        }

        // 1. Normalisasi bobot
        $totalBobot = array_sum($bobot);

        if ($totalBobot <= 0) {
            throw new \InvalidArgumentException(
                'Total bobot harus lebih besar dari nol.'
            );
        }

        $w = array_map(
            fn ($b) => $b / $totalBobot,
            $bobot
        );

        // 2. Menghitung pembagi normalisasi
        $div = [];

        for ($j = 0; $j < $jumlahKriteria; $j++) {
            $jumlahKuadrat = 0;

            foreach ($x as $baris) {
                $jumlahKuadrat += $baris[$j] ** 2;
            }

            $div[$j] = sqrt($jumlahKuadrat);

            if ($div[$j] == 0) {
                throw new \InvalidArgumentException(
                    'Nilai seluruh data pada salah satu kriteria adalah nol.'
                );
            }
        }

        // 3. Matriks ternormalisasi
        $r = [];

        foreach ($x as $i => $baris) {
            foreach ($baris as $j => $nilai) {
                $r[$i][$j] = $nilai / $div[$j];
            }
        }

        // 4. Matriks ternormalisasi terbobot
        $y = [];

        foreach ($r as $i => $baris) {
            foreach ($baris as $j => $nilai) {
                $y[$i][$j] = $nilai * $w[$j];
            }
        }

        // 5. Solusi ideal positif dan negatif
        $plus = [];
        $minus = [];

        for ($j = 0; $j < $jumlahKriteria; $j++) {
            $kolom = array_column($y, $j);

            if ($jenis[$j] === 'benefit') {
                $plus[$j] = max($kolom);
                $minus[$j] = min($kolom);
            } elseif ($jenis[$j] === 'cost') {
                $plus[$j] = min($kolom);
                $minus[$j] = max($kolom);
            } else {
                throw new \InvalidArgumentException(
                    'Jenis kriteria harus benefit atau cost.'
                );
            }
        }

        // 6. Menghitung jarak terhadap solusi ideal
        $dp = [];
        $dn = [];

        foreach ($y as $i => $baris) {
            $jumlahPlus = 0;
            $jumlahMinus = 0;

            for ($j = 0; $j < $jumlahKriteria; $j++) {
                $jumlahPlus += ($baris[$j] - $plus[$j]) ** 2;
                $jumlahMinus += ($baris[$j] - $minus[$j]) ** 2;
            }

            $dp[$i] = sqrt($jumlahPlus);
            $dn[$i] = sqrt($jumlahMinus);
        }

        // 7. Menghitung nilai preferensi
        $v = [];

        foreach ($dp as $i => $jarakPlus) {
            $totalJarak = $jarakPlus + $dn[$i];

            $v[$i] = $totalJarak > 0
                ? $dn[$i] / $totalJarak
                : 0;
        }

        return compact(
            'r',
            'y',
            'plus',
            'minus',
            'dp',
            'dn',
            'v'
        );
    }
}
