@extends('layouts.app')

@section('title', 'Biodata Penghuni')

@section('content')
    <div class="crumb"><a href="{{ route('penghuni.index') }}">Beranda / Data Penghuni</a> / Detail</div>
    <h1>Biodata Penghuni Kos</h1>
    <p class="muted">Detail informasi penghuni {{ $penghuni->nama }}.</p>

    <div class="panel panel-body">
        <dl class="detail">
            <dt>Nama</dt><dd>{{ $penghuni->nama }}</dd>
            <dt>No KTP</dt><dd>{{ $penghuni->no_ktp }}</dd>
            <dt>Pekerjaan</dt><dd>{{ $penghuni->pekerjaan }}</dd>
            <dt>No HP</dt><dd>{{ $penghuni->no_hp }}</dd>
            <dt>Kontak Darurat</dt><dd>{{ $penghuni->kontak_darurat }}</dd>
            <dt>No Kamar</dt><dd>{{ $penghuni->no_kamar }}</dd>
        </dl>

        <div class="form-actions">
            <a href="{{ route('penghuni.index') }}" class="btn">Kembali</a>
            <a href="{{ route('penghuni.edit', $penghuni) }}" class="btn btn-primary">Edit Data</a>
        </div>
    </div>
@endsection

@section('footer')
    <p>Nadiya Fathiya Alifah | 102022500249 | SI-49-07 | Modul Data Penghuni</p>
@endsection
