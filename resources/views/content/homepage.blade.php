@extends('content.layout')
@section('page','home')
@section('title','HomePage')
@section('content')
<section class="hero">
    <h1>JASA<br>KONVEKSI<br>MANG IYUS</h1>
    <p>Memberikan kemudahan transaksi, kualitas yang bermutu,<br>harga yang terjangkau, dan terpercaya.</p>
    <a class="pink" href="{{ route('catalog') }}">Pesan Sekarang</a>
</section>
<main class="homepage">
    @include('content.notice')
    <h2 id="informasi">LAYANAN YANG<br>DITAWARKAN</h2>
    <div class="services">
        @foreach(['xmlid_386_x2'=>'TEPAT WAKTU','transfer'=>'TRANSAKSI TERJAMIN','savemoney'=>'HARGA TERJANGKAU','group_4'=>'KUALITAS TINGGI','group_3'=>'UP TO DATE','vector_9'=>'PEMESANAN MUDAH'] as $icon=>$text)
            <div><img src="{{ asset('img/'.$icon.'.svg') }}" alt="">{{ $text }}</div>
        @endforeach
    </div>
    <h2 id="produk">PRODUK</h2>
    @include('content.gallery')
    <section id="testimoni">
        <div class="between">
            <button data-slide="-1" aria-label="Gambar sebelumnya">«</button><h2>TESTIMONI</h2><button data-slide="1" aria-label="Gambar berikutnya">»</button>
        </div>
        <article>
            <img src="{{ asset('assets/images/screenshot21.png') }}" alt="Jaket komunitas" data-gallery="{{ asset('assets/images/ftx5TjAel1.jpeg') }}">
            <div><h3>◎ &nbsp; Pelanggan</h3>Produknya mantap!, recomended banget ^_^<br><span>★★★★★</span></div>
        </article>
    </section>
</main>
@endsection
