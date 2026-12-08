@php($pesan = $errors->first() ?: session('pesan'))
@if ($pesan)
  <div data-pesan="{{ $pesan }}" hidden></div>
@endif
