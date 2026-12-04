@section('footer')
<p>Greenaura Natharina Sunardi | 102022530043 | SI-49-07 | Modul Staff</p>
@endsection
@if ($errors->any())
  <div class="alert alert-error">
    @foreach ($errors->all() as $e)
      <div>{{ $e }}</div>
    @endforeach
  </div>
@endif