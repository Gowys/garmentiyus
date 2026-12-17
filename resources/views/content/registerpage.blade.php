@extends('content.auth')
@section('title','Daftar akun')
@section('intro','Halo, selamat datang !')
@section('target',route('register.submit'))
@section('before')
    <label>Nama<input name="name" autocomplete="name" maxlength="255" value="{{ old('name') }}" required></label>
@endsection
@section('fields')
    <label>Password<input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Minimal 8 karakter" required></label>
@endsection
@section('submit','Daftar')
@section('links')Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>@endsection
