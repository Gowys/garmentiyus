@extends('content.layout')
@section('title','Kategori')
@section('content')
<main class="sheet">
    @include('content.heading',['heading'=>'Kategori','back'=>route('home')])
    <p class="center">{{ $query ? 'Hasil pencarian “'.$query.'”' : 'Pilih produk, jenis kain, desain dan ukuran. Lanjutkan ke keranjang untuk pembayaran.' }}</p>
    @include('content.gallery')
</main>
@endsection
