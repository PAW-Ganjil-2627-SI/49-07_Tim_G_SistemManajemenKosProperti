@extends('layouts.app')

@section('title', 'Detail Kamar')

@section('content')
    <div class="crumb"><a href="{{ route('kamar.index') }}">Beranda / Master Kamar</a> / Detail</div>
    <h1>Detail Kamar</h1>

    <div class="panel panel-body">
        <dl class="detail">
            <dt>Kode kamar</dt><dd>{{ $kamar->kode_kamar }}</dd>
            <dt>Tipe</dt><dd>{{ $kamar->tipe }}</dd>
            <dt>Ukuran</dt><dd>{{ $kamar->panjang }} x {{ $kamar->lebar }} m</dd>
            <dt>Harga sewa per bulan</dt><dd>Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}</dd>
            <dt>Fasilitas</dt><dd>{{ $kamar->fasilitas ?: '-' }}</dd>
            <dt>Status</dt><dd>{{ $kamar->status }}</dd>
            <dt>Keterangan</dt><dd>{{ $kamar->keterangan ?: '-' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('kamar.index') }}">Kembali</a>
            <a class="btn btn-primary" href="{{ route('kamar.edit', $kamar) }}">Ubah data</a>
        </div>
    </div>
@endsection

@section('footer')
    <p>Laila Husna Mahmuda | 102022500277 | SI-49-07 | Modul Master Kamar</p>
@endsection
