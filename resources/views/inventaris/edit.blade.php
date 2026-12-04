@extends('layouts.app')

@section('title', 'Ubah Barang Inventaris')

@section('content')
    <div class="crumb"><a href="{{ route('inventaris.index') }}">Beranda / Inventaris Aset</a> / Ubah</div>
    <h1>Ubah Barang Inventaris</h1>
    <p class="muted">Perbarui data {{ $inventaris->barang }} ({{ $inventaris->lokasi }}).</p>

    <div class="panel panel-body">
        <form method="POST" action="{{ route('inventaris.update', $inventaris) }}">
            @csrf
            @method('PUT')
            @include('inventaris._form')
        </form>
    </div>
@endsection

@section('footer')
    <p>Clarissa Dwi Evania Chrisna | 102022500182 | SI-49-07 | Modul Inventaris Aset</p>
@endsection
