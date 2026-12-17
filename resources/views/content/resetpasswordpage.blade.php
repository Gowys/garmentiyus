@extends('content.auth')
@section('title','Buat password baru')
@section('target',route('password.update'))
@section('fields')
    <input type="hidden" name="token" value="{{ $token }}">
    <label>Password baru<input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required></label>
    <label>Konfirmasi password<input type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required></label>
@endsection
@section('submit','Simpan password')
@section('links')<a href="{{ route('password.request') }}">Minta tautan baru</a>@endsection
