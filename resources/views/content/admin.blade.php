@extends('content.layout')
@section('title','Dashboard Admin')
@section('content')
<main class="sheet narrow admin">
    @include('content.heading',['heading'=>'Dashboard Admin','back'=>route('home')])
    <div class="actions">
        <a class="pink" href="{{ route('orders.index') }}">Manajemen Pesanan</a>
        <a href="#qris">QRIS</a><a href="{{ route('home') }}">HomePage</a>
    </div>
    <h2>Manajemen Produk</h2>
    <details><summary>＋ Tambah produk</summary>
        @include('content.product',['product'=>new \App\Models\Product()])
    </details>
    @foreach($products as $product)
        <details>
            <summary>{{ $product->nama_produk }} · Rp{{ number_format($product->harga_produk,0,',','.') }}</summary>
            <img src="{{ $product->image }}" width="100" alt="">
            @include('content.product')
            <form method="post" action="{{ route('products.destroy',$product) }}" data-confirm="Hapus produk ini?">
                @csrf @method('DELETE')<button class="danger">Hapus produk</button>
            </form>
        </details>
    @endforeach
    <h2 id="qris">QRIS toko</h2>
    @if($hasQr)<img class="qr" src="{{ route('qris') }}" alt="QRIS saat ini">@endif
    <form method="post" enctype="multipart/form-data" action="{{ route('qris.upload') }}">
        @csrf
        <label>QRIS statis (JPG / PNG, maks. 2 MB)<input type="file" name="qris" accept="image/jpeg,image/png" required></label>
        <button class="pink">Simpan QRIS</button>
    </form>
    <details><summary>Daftar akun admin</summary>
        <form method="post" action="{{ route('admin.account') }}">
            @csrf
            <label>Nama<input name="name" required></label>
            <label>Email<input name="email" type="email" required></label>
            <label>Password<input name="password" type="password" minlength="8" autocomplete="new-password" required></label>
            <label>Konfirmasi password<input name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></label>
            <button class="pink">Daftar</button>
        </form>
    </details>
</main>
@endsection
