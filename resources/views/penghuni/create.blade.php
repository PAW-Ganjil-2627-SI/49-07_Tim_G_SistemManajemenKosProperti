@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
    <div class="crumb"><a href="{{ route('penghuni.index') }}">Beranda / Data Penghuni</a> / Tambah</div>
    <h1>Form Penghuni Baru</h1>
    <p class="muted">Isi data pribadi penghuni baru.</p>

    <div class="panel panel-body">
        <form action="{{ route('penghuni.store') }}" method="POST">
            @include('penghuni._form')
        </form>
    </div>
@endsection

@section('footer')
    <p>Nadiya Fathiya Alifah | 102022500249 | SI-49-07 | Modul Data Penghuni</p>
@endsection
