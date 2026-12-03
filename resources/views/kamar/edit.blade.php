@extends('layouts.app')

@section('title', 'Ubah Kamar')

@section('content')
    <div class="crumb"><a href="{{ route('kamar.index') }}">Beranda / Master Kamar</a> / Ubah</div>
    <h1>Ubah Kamar</h1>
    <p class="muted">Perbarui data kamar {{ $kamar->kode_kamar }}.</p>

    <div class="panel panel-body">
        <form method="POST" action="{{ route('kamar.update', $kamar) }}">
            @csrf
            @method('PUT')
            @include('kamar._form')
        </form>
    </div>
@endsection

@section('footer')
    <p>Laila Husna Mahmuda | 102022500277 | SI-49-07 | Modul Master Kamar</p>
@endsection
