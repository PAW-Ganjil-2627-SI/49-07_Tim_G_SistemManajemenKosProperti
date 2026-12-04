@extends('layouts.app')
@section('footer')
<p>Greenaura Natharina Sunardi | 102022530043 | SI-49-07 | Modul Staff</p>
@endsection
@section('title', 'Edit Staff')

@section('content')
  <div class="tabs">
    <a href="{{ route('staff.index') }}" class="tab active">Data Staff</a>
    <a href="{{ route('staff.jadwal') }}" class="tab">Jadwal Staff</a>
  </div>

  <h1>Edit Staff</h1>

  @include('staff._notif')

  <form action="{{ route('staff.update', $staff->id) }}" method="post" class="form-grid">
    @csrf
    @method('PUT')
    @include('staff._form')
    <div class="form-actions">
      <a href="{{ route('staff.index') }}" class="btn" style="margin-right:10px">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
  </form>
@endsection
