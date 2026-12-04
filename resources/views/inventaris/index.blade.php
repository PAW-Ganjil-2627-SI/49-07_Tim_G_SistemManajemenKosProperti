@extends('layouts.app')

@section('title', 'Inventaris Aset')

@section('content')
    <div class="crumb">Beranda / Inventaris Aset</div>
    <h1>Inventaris Aset</h1>
    <p class="muted">Kelola data barang inventaris, lokasi, merek, dan kondisi aset kos.</p>

    <form class="toolbar" method="GET" action="{{ route('inventaris.index') }}">
        <input class="input" type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari barang, merek, atau lokasi...">
        <select class="input" name="lokasi">
            <option value="">Semua lokasi</option>
            @foreach (\App\Models\Inventaris::DAFTAR_LOKASI as $lantai => $isi)
                <optgroup label="{{ $lantai }}">
                    @foreach ($isi as $lokasi)
                        <option value="{{ $lokasi }}" @selected(request('lokasi') === $lokasi)>{{ $lokasi }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        <select class="input" name="kondisi">
            <option value="">Semua kondisi</option>
            @foreach (\App\Models\Inventaris::KONDISI as $kondisi)
                <option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>{{ $kondisi }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Cari</button>
        <a class="btn btn-primary" href="{{ route('inventaris.create') }}">+ Tambah Barang</a>
    </form>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>Lokasi</th><th>Barang</th><th>Merek</th>
                        <th>Kondisi</th><th>Keterangan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($inventaris as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->barang }}</td>
                        <td>{{ $item->merek }}</td>
                        <td><span class="status">{{ $item->kondisi }}</span></td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-sm" href="{{ route('inventaris.show', $item) }}">Lihat</a>
                                <a class="btn btn-sm" href="{{ route('inventaris.edit', $item) }}">Ubah</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('inventaris.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus barang inventaris ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Belum ada data inventaris yang cocok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-info">Menampilkan {{ $inventaris->count() }} data inventaris.</div>
    </section>
@endsection

@section('footer')
    <p>Clarissa Dwi Evania Chrisna | 102022500182 | SI-49-07 | Modul Inventaris Aset</p>
@endsection
