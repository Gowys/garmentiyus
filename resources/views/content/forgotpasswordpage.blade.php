@extends('content.auth')
@section('title','Lupa Password?')
@section('target',route('password.email'))
@section('fields')<small>Masukkan email akun untuk menerima tautan reset password.</small>@endsection
@section('submit','Send Now')
@section('links')<a href="{{ route('login') }}">Kembali ke login</a>@endsection
