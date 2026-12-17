@extends('content.auth')
@section('title','Masuk ke akun anda')
@section('intro','Selamat datang kembali')
@section('target', route('login.submit'))
@section('fields')
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <div class="between"><label><input type="checkbox" name="remember" value="1"> Remember me</label>
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>
@endsection
@section('submit','Login now')
@section('links')Belum punya akun? <a href="{{ route('register') }}">Daftar disini</a>@endsection
