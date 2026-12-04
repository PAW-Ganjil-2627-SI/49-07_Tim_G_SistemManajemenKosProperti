<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Kos SJB</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- CSS khusus modul (opsional) masuk lewat @push('styles') --}}
    @stack('styles')
</head>
<body>
@php
    // Menu sidebar. Format: [teks menu, nama route halaman utama, pola route biar menu nyala]
    // Kalau route modul belum ada (belum di-merge), link otomatis jadi "#" jadi tidak error.
    $menu = [
        ['Master Kamar',    'kamar.index',    'kamar.*'],
        ['Data Penghuni',   'penghuni.index', 'penghuni.*'],
        ['Staff',           'staff.index',    'staff.*'],
        ['Inventaris Aset', 'inventaris.index', 'inventaris.*'],
    ];
@endphp
<div class="layout">
    <aside class="sidebar">
        <div class="logo"><img src="{{ asset('img/logo-sjb.png') }}" alt="Logo SJB"></div>
        <div class="sub">Kelola Kos SJB</div>
        @foreach ($menu as [$teks, $namaRoute, $pola])
            <a href="{{ Route::has($namaRoute) ? route($namaRoute) : '#' }}"
               class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $teks }}</a>
        @endforeach
    </aside>

    <div class="content">
        <header class="topbar">
            <span>Sistem Manajemen Kos &amp; Properti</span>
            <span>
                Halo, <strong>{{ auth()->user()->username }}</strong> ({{ ucfirst(auth()->user()->role) }})
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-sm">Keluar</button>
                </form>
            </span>
        </header>

        <main>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

        <footer class="footer">
            {{-- Tiap modul isi @section('footer') dengan Nama | NIM | Kelas - Modul --}}
            @yield('footer')
            <p>Kelompok SJB | Studi Kasus Sistem Manajemen Kos &amp; Properti</p>
        </footer>
    </div>
</div>
</body>
</html>
