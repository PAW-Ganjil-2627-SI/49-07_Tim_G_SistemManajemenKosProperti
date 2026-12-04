@extends('layouts.app')

@section('title', 'Detail Barang Inventaris')

@section('content')
    <div class="crumb"><a href="{{ route('inventaris.index') }}">Beranda / Inventaris Aset</a> / Detail</div>
    <h1>Detail Barang Inventaris</h1>
    <p class="muted">Informasi lengkap aset {{ $inventaris->barang }} di {{ $inventaris->lokasi }}.</p>

    <div class="panel panel-body">
        <dl class="detail">
            <dt>Lokasi</dt><dd>{{ $inventaris->lokasi }}</dd>
            <dt>Barang</dt><dd>{{ $inventaris->barang }}</dd>
            <dt>Merek</dt><dd>{{ $inventaris->merek }}</dd>
            <dt>Kondisi</dt><dd>{{ $inventaris->kondisi }}</dd>
            <dt>Keterangan</dt><dd>{{ $inventaris->keterangan ?: '-' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('inventaris.index') }}">Kembali</a>
            <a class="btn btn-primary" href="{{ route('inventaris.edit', $inventaris) }}">Ubah data</a>
        </div>
    </div>
@endsection

@section('footer')
    <p>Clarissa Dwi Evania Chrisna | 102022500182 | SI-49-07 | Modul Inventaris Aset</p>
@endsection
