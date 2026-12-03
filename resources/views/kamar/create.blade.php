@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
    <div class="crumb"><a href="{{ route('kamar.index') }}">Beranda / Master Kamar</a> / Tambah</div>
    <h1>Tambah Kamar</h1>
    <p class="muted">Isi data kamar baru.</p>

    <div class="panel panel-body">
        <form method="POST" action="{{ route('kamar.store') }}">
            @csrf
            @include('kamar._form')
        </form>
    </div>
@endsection

@section('footer')
    <p>Laila Husna Mahmuda | 102022500277 | SI-49-07 | Modul Master Kamar</p>
@endsection
