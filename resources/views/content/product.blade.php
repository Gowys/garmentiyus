<form action="{{ $product->exists ? route('products.update',$product) : route('products.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @if($product->exists) @method('PATCH') @endif
    <label>Nama produk<input name="nama_produk" value="{{ $product->nama_produk }}" required maxlength="100"></label>
    <label>Kategori<select name="kategori">
        @foreach(array_keys(\App\Models\Product::GALLERY) as $category)
            <option value="{{ $category }}" {{ $category===$product->kategori?'selected':'' }}>{{ ucfirst($category) }}</option>
        @endforeach
    </select></label>
    <label>Harga satuan (Rp)<input type="number" name="harga_produk" min="1" max="999999999" value="{{ $product->harga_produk }}" required></label>
    <label>Foto (JPG / PNG, maks. 2 MB)<input type="file" name="foto" accept="image/jpeg,image/png" {{ $product->exists?'':'required' }}></label>
    <button class="pink">Simpan produk</button>
</form>
