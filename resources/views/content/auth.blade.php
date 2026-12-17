@extends('content.layout')
@section('page','auth')
@section('hideFooter','yes')
@section('content')
<main class="auth-panel">
    <div>
        @yield('intro')
        <h1>@yield('title')</h1>
        @include('content.notice')
        <form action="@yield('target')" method="post">
            @csrf
            @yield('before')
            <label>Email<input type="email" name="email" autocomplete="email" value="{{ old('email', $email ?? '') }}" required></label>
            @yield('fields')
            <button class="pink">@yield('submit')</button>
        </form>
        @yield('links')
    </div>
</main>
@endsection
