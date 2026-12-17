<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShopController extends Controller
{
    const QR = 'qris/merchant';
    const IMAGE = 'image|mimes:jpg,jpeg,png|max:2048';

    public function dashboard()
    {
        if (!auth()->user()->can('admin')) {
            return $this->home();
        }

        return view('content.admin', [
            'products'=>Product::orderBy('kategori')->get(),
            'hasQr'=>Storage::disk('local')->exists(self::QR),
        ]);
    }

    public function home()
    {
        return view('content.homepage', ['groups'=>Product::all()->groupBy('kategori')]);
    }

    public function catalog(Request $request)
    {
        $query = $request->validate(['q'=>'nullable|string|max:80'])['q'] ?? '';
        $groups = Product::where(function ($builder) use ($query) {
            $builder->where('nama_produk', 'like', "%$query%")->orWhere('kategori', 'like', "%$query%");
        })->get()->groupBy('kategori');
        return view('content.catalog', compact('groups', 'query'));
    }

    public function photo(Product $product)
    {
        abort_unless(Str::startsWith($product->foto_produk, 'products/'), 404);
        return $this->image('public', $product->foto_produk);
    }

    public function qris()
    {
        return $this->image('local', self::QR);
    }

    private function image($disk, $path)
    {
        $storage = Storage::disk($disk);
        abort_unless($storage->exists($path), 404);
        return response()->file($storage->path($path), [
            'Content-Type'=>$storage->mimeType($path),
            'X-Content-Type-Options'=>'nosniff',
            'Cache-Control'=>'private, no-store',
        ]);
    }

    public function file(Order $order, $kind)
    {
        $this->authorizeOrder($order);
        $path = $kind === 'desain' ? $order->foto_pesanan : $order->bukti;
        $folder = $kind === 'desain' ? 'designs/' : 'proofs/';
        abort_unless($path && $path === $folder.basename($path), 404);
        return $this->image('local', $path);
    }

    private function authorizeOrder(Order $order)
    {
        abort_unless($order->id_user === auth()->id() || auth()->user()->can('admin'), 403);
    }

    public function index()
    {
        $orders = Order::with(['user','product'])
            ->when(!auth()->user()->can('admin'), fn ($q) => $q->where('id_user', auth()->id()))
            ->orderByDesc('id')->paginate(15);
        return view('content.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $hasQr = Storage::disk('local')->exists(self::QR);
        return view('content.cart', compact('order', 'hasQr'));
    }

    public function create($category)
    {
        return $this->form($category, new Order());
    }

    public function edit(Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->editable(), 403);
        return $this->form($order->product->kategori, $order);
    }

    private function form($category, Order $order)
    {
        $products = Product::where('kategori', $category)->get();
        return view('content.category', compact('category','products','order'));
    }

    public function store(Request $request)
    {
        return $this->saveOrder($request, new Order());
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        return $this->saveOrder($request, $order);
    }

    private function saveOrder(Request $request, Order $order)
    {
        $sizes = array_fill_keys(array_keys(Order::SIZES), 'required|integer|min:0|max:9999');
        $data = $request->validate($sizes + [
            'product_id'=>'required|integer|exists:produk,id',
            'kain'=>['required', Rule::in(array_keys(Order::FABRICS))],
            'extras'=>'nullable|array|max:2',
            'extras.*'=>'distinct|in:sablon,bordir',
            'design'=>'nullable|'.self::IMAGE,
        ]);
        $counts = array_intersect_key($data, $sizes);
        $qty = array_sum($counts);
        if (!$qty) {
            throw ValidationException::withMessages(['small'=>'Masukkan minimal satu potong.']);
        }

        DB::transaction(function () use ($order, $data, $counts, $qty, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            if ($order->exists) {
                $order->newQuery()->lockForUpdate()->findOrFail($order->id);
                $order->refresh();
                abort_unless($order->editable(), 403);
            } else {
                $order->id_user = auth()->id();
            }
            $order->fill($counts);
            $order->id_produk = $product->id;
            $order->nama_produk = $product->nama_produk;
            $order->harga_satuan = $product->harga_produk;
            $order->kain = $data['kain'];
            $order->lainnya = $data['extras'] ?? [];
            $order->foto_pesanan = $request->hasFile('design')
                ? $request->file('design')->store('designs','local') : ($order->foto_pesanan ?? '');
            $order->total = $product->harga_produk * $qty;
            $order->status = 'not paid';
            $order->metode = null;
            $order->bukti = null;
            $order->save();
        });
        return redirect()->route('orders.show', $order);
    }

    public function destroy(Order $order)
    {
        $this->authorizeOrder($order);
        DB::transaction(function () use ($order) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($locked->editable() || auth()->user()->can('admin'), 403);
            $locked->delete();
        });
        return redirect()->route('orders.index')->with('status','Pesanan dihapus dari daftar.');
    }

    public function pay(Request $request, Order $order)
    {
        abort_unless($order->id_user === auth()->id(), 403);
        $data = $request->validate([
            'metode'=>'required|in:cash,qris',
            'bukti'=>'required_if:metode,qris|nullable|'.self::IMAGE,
            'amount'=>'required|integer|min:1',
        ]);
        DB::transaction(function () use ($order, $request, $data) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($locked->editable(), 403);
            if (!$locked->harga_satuan || $locked->amount !== (int) $data['amount']) {
                throw ValidationException::withMessages(['amount'=>'Tinjau kembali pesanan dan total sebelum membayar.']);
            }
            if ($data['metode'] === 'qris') {
                if (!Storage::disk('local')->exists(self::QR)) {
                    throw ValidationException::withMessages(['metode'=>'QRIS toko belum tersedia.']);
                }
                $locked->bukti = $request->file('bukti')->store('proofs', 'local');
            } else {
                $locked->bukti = null;
            }
            $locked->metode = $data['metode'];
            $locked->status = 'review';
            $locked->save();
        });
        return redirect()->route('orders.show', $order)->with('status', 'Pesanan menunggu konfirmasi pembayaran oleh admin.');
    }
}
