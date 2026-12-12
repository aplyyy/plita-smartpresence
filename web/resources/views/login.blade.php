@extends('layout')
@section('isi')
<form method="POST" action="/login">
    @csrf
    <label>Username <input name="username" value="{{ old('username') }}" required autofocus></label>
    <label>Password <input name="password" type="password" required></label>
    @error('username') <p style="color:#BB080B">{{ $message }}</p> @enderror
    <button>Masuk</button>
</form>
@endsection
