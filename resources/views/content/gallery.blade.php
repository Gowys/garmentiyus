<div class="gallery">
    @foreach(\App\Models\Product::GALLERY as $category=>$examples)
        @if($groups->has($category))
            @php($items = $groups->get($category))
            <a href="{{ route('orders.create', $category) }}">
                <div>
                    @if($category === 'kemeja' && empty($query))
                        @foreach(array_slice($examples,0,2) as $file)<img src="{{ asset('assets/images/'.$file) }}" alt="">@endforeach
                    @endif
                    @foreach($items->take(4) as $product)
                        <img src="{{ $product->image }}" alt="{{ $product->nama_produk }}">
                    @endforeach
                </div>
                <section>{{ strtoupper($category) }}<small>Mulai dari Rp.</small>
                    @php($price = $items->min('harga_produk'))
                    <strong>{{ $price % 1000 === 0 ? $price/1000 .'k' : number_format($price,0,',','.') }}</strong>
                </section>
            </a>
        @endif
    @endforeach
    @if($groups->isEmpty())<p>Produk tidak ditemukan. <a href="{{ route('catalog') }}">Lihat semua kategori</a></p>@endif
</div>
