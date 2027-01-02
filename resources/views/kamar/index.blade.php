@extends('layouts.app')

@section('title', 'Master Kamar')

@section('content')
    <div class="crumb">Beranda / Master Kamar</div>
    <h1>Master Kamar</h1>
    <p class="muted">Kelola tipe kamar, ukuran, harga sewa dasar, dan fasilitas kamar.</p>

    <form class="toolbar" method="GET" action="{{ route('kamar.index') }}">
        <input class="input" type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau tipe kamar...">
        <select class="input" name="tipe">
            <option>Semua tipe</option>
            @foreach (['Standard', 'Deluxe', 'Premium'] as $tipe)
                <option value="{{ $tipe }}" @selected(request('tipe') === $tipe)>{{ $tipe }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Cari</button>
        <a class="btn btn-primary" href="{{ route('kamar.create') }}">+ Tambah Kamar</a>
    </form>

    <dic class="panel panel-body">
        <strong>Jumlah kamar per staff</strong>
        <ul>
            @foreach ($daftar as $item)
                <li>{{$item->nama}}:{{$item->kamar_count}}kamar</li>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>Kode</th><th>Tipe</th><th>Ukuran</th>
                        <th>Harga Sewa / Bulan</th><th>Fasilitas</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kamars as $kamar)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kamar->kode_kamar }}</td>
                        <td>{{ $kamar->tipe }}</td>
                        <td>{{ $kamar->panjang }} x {{ $kamar->lebar }} m</td>
                        <td>Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}</td>
                        <td>
                            @foreach (array_filter(array_map('trim', explode(',', $kamar->fasilitas ?? ''))) as $f)
                                <span class="badge">{{ $f }}</span>
                            @endforeach
                        </td>
                        <td><span class="status">{{ $kamar->status }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-sm" href="{{ route('kamar.show', $kamar) }}">Lihat</a>
                                <a class="btn btn-sm" href="{{ route('kamar.edit', $kamar) }}">Ubah</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('kamar.destroy', $kamar) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Belum ada data kamar yang cocok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-info">Menampilkan {{ $kamars->count() }} data kamar.</div>
    </section>
@endsection

@section('footer')
    <p>Laila Husna Mahmuda | 102022500277 | SI-49-07 | Modul Master Kamar</p>
@endsection
