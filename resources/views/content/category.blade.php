@extends('content.layout')
@section('title',ucfirst($category))
@section('content')
<main class="sheet">
    @include('content.heading',['heading'=>ucfirst($category),'back'=>route('catalog')])
    <form class="customize" action="{{ $order->exists ? route('orders.update',$order) : route('orders.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if($order->exists) @method('PATCH') @endif
        <h2>Jenis Kain</h2>
        <div class="choices">
            @foreach(\App\Models\Order::FABRICS as $name=>$file)
                <label><input type="radio" name="kain" value="{{ $name }}" required {{ old('kain',$order->kain)===$name?'checked':'' }}>
                    <span><img src="{{ asset('assets/images/'.$file) }}" alt="">{{ $name }}</span>
                </label>
            @endforeach
        </div>
        <h2>Kategori</h2>
        <div class="choices">
            @forelse($products as $product)
                <label><input type="radio" name="product_id" value="{{ $product->id }}" data-price="{{ $product->harga_produk }}" required {{ old('product_id',$order->id_produk)==$product->id?'checked':'' }}>
                    <span><img src="{{ $product->image }}" alt="">{{ $product->nama_produk }}
                        <small>Rp{{ number_format($product->harga_produk,0,',','.') }} / pcs</small>
                    </span>
                </label>
            @empty<p>Kategori belum tersedia.</p>@endforelse
        </div>
        <h2>Lainnya</h2>
        <div class="options">
            @foreach(['bordir','sablon'] as $extra)
                <label><input type="checkbox" name="extras[]" value="{{ $extra }}" {{ in_array($extra,(array) old('extras',session()->hasOldInput() ? [] : $order->lainnya))?'checked':'' }}>{{ ucfirst($extra) }}</label>
            @endforeach
        </div>
        <label class="upload">
            <input type="file" name="design" accept="image/jpeg,image/png" aria-label="Unggah desain">
            <span><svg viewBox="0 0 24 24"><path d="M7 18H6a5 5 0 0 1 0-10 6 6 0 0 1 12 1 4.5 4.5 0 0 1 0 9h-1M12 22V11m-4 4 4-4 4 4"/></svg>CHOOSE SCAN</span>
            <img hidden alt="Pratinjau desain">
            <b>Upload</b>
            <small>JPG / PNG · Maks. 2 MB</small>
        </label>
        @if(str_starts_with($order->foto_pesanan ?? '', 'designs/'))
            <a href="{{ route('orders.file',[$order,'desain']) }}">Lihat desain saat ini</a>
        @endif
        <h2>Ukuran</h2>
        <div class="sizes">
            @foreach(\App\Models\Order::SIZES as $key=>$label)
                <div class="between">
                    <label for="{{ $key }}">{{ $label }}</label>
                    <div><button type="button" data-step="-1" aria-label="Kurangi {{ $label }}">−</button>
                    <input id="{{ $key }}" name="{{ $key }}" type="number" min="0" max="9999" required value="{{ old($key, $order->$key ?? 0) }}">
                    <button type="button" data-step="1" aria-label="Tambah {{ $label }}">+</button></div>
                </div>
            @endforeach
        </div>
        <button class="total between" {{ $products->isEmpty()?'disabled':'' }}><output>Rp0</output><span>{{ $order->exists?'Simpan perubahan':'Keranjang' }} &nbsp; ❯</span></button>
    </form>
</main>
@endsection
