@extends('content.layout')
@section('title','Keranjang')
@section('content')
<main class="sheet narrow">
    @include('content.heading',['heading'=>auth()->user()->can('admin')?'Manajemen Pesanan':'Keranjang','back'=>route('dashboard')])
    @forelse($orders as $order)
        <a class="row" href="{{ route('orders.show',$order) }}">
            <img src="{{ $order->product->image }}" alt="">
            <div><b>#{{ $order->id }} · {{ $order->title }}</b>
                <p>{{ $order->quantity }} pcs @can('admin') · {{ $order->user->name }} @endcan</p>
                <span>{{ $order->label }}</span>
            </div>
            <strong>{{ $order->harga_satuan || $order->editable() ? 'Rp'.number_format($order->amount,0,',','.') : 'Riwayat' }} &nbsp; ❯</strong>
        </a>
    @empty<p>Belum ada pesanan.</p>@endforelse
    <div class="between">
        @if($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">‹ Sebelumnya</a>@endif
        <a class="pink" href="{{ route('catalog') }}">Pesan Sekarang</a>
        @if($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">Berikutnya ›</a>@endif
    </div>
</main>
@endsection
