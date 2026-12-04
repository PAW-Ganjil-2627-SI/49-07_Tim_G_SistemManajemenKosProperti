@extends('layouts.app')

@section('title', 'Tambah Barang Inventaris')

@section('content')
    <div class="crumb"><a href="{{ route('inventaris.index') }}">Beranda / Inventaris Aset</a> / Tambah</div>
    <h1>Tambah Barang Inventaris</h1>
    <p class="muted">Isi data barang inventaris baru.</p>

    <div class="panel panel-body">
        <form method="POST" action="{{ route('inventaris.store') }}">
            @csrf
            @include('inventaris._form')
        </form>
    </div>
@endsection

@section('footer')
    <p>Clarissa Dwi Evania Chrisna | 102022500182 | SI-49-07 | Modul Inventaris Aset</p>
@endsection
