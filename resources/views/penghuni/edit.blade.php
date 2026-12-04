@extends('layouts.app')

@section('title', 'Edit Penghuni')

@section('content')
    <div class="crumb"><a href="{{ route('penghuni.index') }}">Beranda / Data Penghuni</a> / Ubah</div>
    <h1>Edit Data Penghuni</h1>
    <p class="muted">Perbarui data penghuni {{ $penghuni->nama }}.</p>

    <div class="panel panel-body">
        <form action="{{ route('penghuni.update', $penghuni) }}" method="POST">
            @method('PUT')
            @include('penghuni._form')
        </form>
    </div>
@endsection

@section('footer')
    <p>Nadiya Fathiya Alifah | 102022500249 | SI-49-07 | Modul Data Penghuni</p>
@endsection
