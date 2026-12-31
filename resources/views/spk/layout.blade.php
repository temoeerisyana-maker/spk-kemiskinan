<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SPK Prioritas Kemiskinan</title>

    <link rel="stylesheet" href="{{ asset('css/spk.css') }}">
</head>

<body>

<header>
    <h1>SPK Prioritas Penanganan Kemiskinan</h1>
    <p>Kabupaten/Kota di Indonesia · Metode TOPSIS</p>
</header>

<nav>
    @foreach ([
        'dashboard' => 'Dashboard',
        'data' => 'Data Alternatif',
        'kriteria' => 'Kriteria & Bobot',
        'perhitungan' => 'Perhitungan',
        'peringkat' => 'Peringkat'
    ] as $k => $t)

        <a
            href="{{ route('spk', ['halaman' => $k]) }}"
            class="{{ request()->segment(2) === $k || (!request()->segment(2) && $k === 'dashboard') ? 'on' : '' }}"
        >
            {{ $t }}
        </a>

    @endforeach
</nav>

<main>

    @if (session('ok'))
        <div class="card">
            {{ session('ok') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="card err">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($contoh ?? false)
        <p>
            <small>
                Data contoh: 10 dari 514 alternatif.
                Peringkat hanya berlaku di antara data yang dimuat.
            </small>
        </p>
    @endif

    @yield('isi')

</main>

</body>
</html>
