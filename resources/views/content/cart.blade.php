@extends('content.layout')
@section('title','Keranjang')
@section('content')
<main class="sheet">
    @include('content.heading',['heading'=>'Keranjang','back'=>route('orders.index')])
    @php($canPay = $order->editable() && $order->harga_satuan && $order->id_user === auth()->id())
    <form class="checkout" method="post" action="{{ route('orders.pay',$order) }}" enctype="multipart/form-data">
        @csrf
        @if($canPay)
            <input name="amount" type="hidden" value="{{ $order->amount }}">
            <div class="options">
                <label><input type="radio" name="metode" value="cash" {{ old('metode',$hasQr?'qris':'cash')==='cash'?'checked':'' }}>Cash</label>
                <label><input type="radio" name="metode" value="qris" {{ old('metode',$hasQr?'qris':'cash')==='qris'?'checked':'' }} {{ !$hasQr?'disabled':'' }}>Non - Cash</label>
            </div>
            <section data-method="cash">
                <p>Bayar tunai langsung ke Mang Iyus. Tunjukkan nomor pesanan #{{ $order->id }} saat membayar.</p>
                @unless($hasQr)<small>QRIS belum tersedia.</small>@endunless
            </section>
            @if($hasQr)
                <section data-method="qris">
                    <img class="qr" src="{{ route('qris') }}" alt="QRIS GarmentIYUS">
                    <p>Pindai QRIS dan masukkan Rp{{ number_format($order->amount,0,',','.') }}.</p>
                    <label>Bukti pembayaran (JPG / PNG, maks. 2 MB)<input type="file" name="bukti" accept="image/jpeg,image/png"></label>
                </section>
            @endif
        @endif
        <article>
            <h3>#{{ $order->id }} · {{ $order->title }}</h3>
            @can('admin')<p>{{ $order->user->name }} · {{ $order->user->email }}</p>@endcan
            <p>{{ $order->kain }} {{ implode(' · ', (array)$order->lainnya) }}</p>
            <p>{{ $order->label }} {{ strtoupper($order->metode ?? '') }}</p>
            @if($order->status==='not paid' && $order->metode)<p>Pembayaran belum terkonfirmasi. Periksa transaksi sebelum mengirim ulang.</p>@endif
            @if(str_starts_with($order->foto_pesanan, 'designs/'))
                <a href="{{ route('orders.file',[$order,'desain']) }}" target="_blank" rel="noopener">Lihat desain</a>
            @endif
            @if($order->bukti)<a href="{{ route('orders.file',[$order,'bukti']) }}" target="_blank" rel="noopener">Lihat bukti pembayaran</a>@endif
        </article>
        @foreach(\App\Models\Order::SIZES as $key=>$label)
            <div class="between cost">{{ $label }} × {{ $order->$key }}
                @if($order->harga_satuan || $order->editable())
                    <span>Rp{{ number_format($order->$key * ($order->harga_satuan ?: $order->product->harga_produk),0,',','.') }}</span>
                @endif
            </div>
        @endforeach
        @if($order->harga_satuan || $order->editable())
            <div class="total between">Rp{{ number_format($order->amount,0,',','.') }}
                @if($canPay)<button class="pink">Konfirmasi Pesanan</button>@endif
            </div>
        @endif
        @if(!$order->harga_satuan && $order->editable())<p>Pilih kain dan simpan ulang pesanan lama untuk memastikan total sebelum membayar.</p>@endif
    </form>
    <div class="actions">
        @if($order->editable())<a href="{{ route('orders.edit',$order) }}">Edit pesanan</a>@endif
        @can('admin')
            @foreach(\App\Models\Order::NEXT[$order->status] ?? [] as $next)
                <form method="post" action="{{ route('orders.status',$order) }}">
                    @csrf @method('PATCH')
                    <button name="status" class="pink" value="{{ $next }}">{{ ['paid'=>'Konfirmasi lunas','not paid'=>'Tolak pembayaran','processing'=>'Mulai produksi','deliver'=>'Kirim pesanan','finish'=>'Selesaikan'][$next] }}</button>
                </form>
            @endforeach
        @endcan
        @if($order->editable() || auth()->user()->can('admin'))
            <form method="post" action="{{ route('orders.destroy',$order) }}" data-confirm="Hapus pesanan dari daftar?">
                @csrf @method('DELETE')<button class="danger">Hapus pesanan</button>
            </form>
        @endif
    </div>
</main>
@endsection
