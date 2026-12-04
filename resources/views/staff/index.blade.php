@extends('layouts.app')
@section('footer')
<p>Greenaura Natharina Sunardi | 102022530043 | SI-49-07 | Modul Staff</p>
@endsection
@section('title', 'Daftar Staff')

@section('content')
  <div class="tabs">
    <a href="{{ route('staff.index') }}" class="tab active">Data Staff</a>
    <a href="{{ route('staff.jadwal') }}" class="tab">Jadwal Staff</a>
  </div>

  <h1>Daftar Staff</h1>

  @include('staff._notif')

  {{-- CREATE: form tambah staff --}}
  <form action="{{ route('staff.store') }}" method="post" class="form-grid">
    @csrf
    @include('staff._form')
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">+ Daftarkan Staff</button>
    </div>
  </form>

  {{-- READ: tabel staff --}}
  <h2>Data Staff</h2>
  <div class="panel">
    <div class="table-wrap">
      <table class="table">
      <thead>
        <tr>
          <th>No.</th><th>Nama</th><th>Jobdesk</th><th>Area Kerja</th>
          <th>Usia</th><th>Kontak</th><th>TTL</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($daftar as $row)
          <tr>
            <td>{{ $loop->iteration }}.</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->jobdesk }}</td>
            <td>{{ $row->area_kerja }}</td>
            <td>{{ $row->usia }}</td>
            <td>{{ $row->no_telepon }}</td>
            <td>{{ $row->ttl }}</td>
            <td class="row-actions">
              {{-- UPDATE: link ke halaman edit --}}
              <a href="{{ route('staff.edit', $row->id) }}" class="btn btn-sm">Edit</a>
              {{-- DELETE: hanya tampil untuk admin --}}
              @if (auth()->user()->role === 'admin')
                <form action="{{ route('staff.destroy', $row->id) }}" method="post"
                      onsubmit="return confirm('Hapus data staff ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="empty">Belum ada data staff.</td></tr>
        @endforelse
      </tbody>
      </table>
    </div>
  </div>
@endsection
