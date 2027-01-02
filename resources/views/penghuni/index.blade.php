@extends('layouts.app')

@section('title', 'Data Penghuni')

@section('content')
    <div class="crumb">Beranda / Data Penghuni</div>
    <h1>Data Penghuni Kos SJB</h1>
    <p class="muted">Lihat data lengkap seluruh penghuni Kos SJB.</p>

    <div class="toolbar">
        <input type="text" class="input" placeholder="Cari nama penghuni...">
        <form method="GET"
            action="{{ route('penghuni.index') }}">
            <select name="kamar_id" class="input">
                <option value="">Semua kamar</option>
                @foreach ($kamars as $k)
                <option value="{{ $k->id_kamar }}"
                @selected(request('kamar_id')== $k->id_kamar)> {{ $k->kode_kamar }} </option>
                @endforeach

                
             <option>Filter</option>
        </select>
        <a href="{{ route('penghuni.create') }}" class="btn btn-primary">+ Tambah Penghuni</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>No KTP</th>
                        <th>Pekerjaan</th>
                        <th>Kamar</th>
                        <th>No HP</th>
                        <th>Kontak Darurat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($penghuni as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->nama }}</td>
                        <td>{{ $row->no_ktp }}</td>
                        <td>{{ $row->pekerjaan }}</td>
                        <td>{{ $row->no_kamar }}</td>
                        <td>{{ $row->no_hp }}</td>
                        <td>{{ $row->kontak_darurat }}</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('penghuni.show', $row) }}" class="btn btn-sm">Lihat</a>
                                <a href="{{ route('penghuni.edit', $row) }}" class="btn btn-sm">Ubah</a>
                                @if (auth()->user()->isAdmin())
                                    <form action="{{ route('penghuni.destroy', $row) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">Belum ada data penghuni.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-info">Menampilkan {{ $penghuni->count() }} data penghuni.</div>
    </section>
@endsection

@section('footer')
    <p>Nadiya Fathiya Alifah | 102022500249 | SI-49-07 | Modul Data Penghuni</p>
@endsection
