<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function account(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:users,email',
            'password'=>'required|string|min:8|max:72|confirmed',
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data + ['role'=>'admin']);
        event(new Registered($user));
        return back()->with('status', 'Admin baru berhasil didaftarkan.');
    }

    public function upload(Request $request)
    {
        $request->validate(['qris'=>'required|'.ShopController::IMAGE]);
        $request->file('qris')->storeAs('qris', 'merchant', 'local');
        return back()->with('status', 'QRIS toko diperbarui.');
    }

    public function store(Request $request)
    {
        return $this->save($request, new Product());
    }

    public function update(Request $request, Product $product)
    {
        return $this->save($request, $product);
    }

    private function save(Request $request, Product $product)
    {
        $data = $request->validate([
            'kategori'=>'required|in:kaos,kemeja,jaket',
            'nama_produk'=>'required|string|max:100',
            'harga_produk'=>'required|integer|min:1|max:999999999',
            'foto'=>($product->exists ? 'nullable|' : 'required|').ShopController::IMAGE,
        ]);
        if ($request->hasFile('foto')) {
            $data['foto_produk'] = $request->file('foto')->store('products', 'public');
        }
        unset($data['foto']);
        $product->fill($data)->save();
        return back()->with('status','Produk disimpan.');
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            // The imported foreign key cascades. Preserve order history, including archived orders.
            if ($locked->orders()->withTrashed()->exists()) {
                throw ValidationException::withMessages(['produk'=>'Produk sudah memiliki riwayat pesanan.']);
            }
            $locked->delete();
        });
        return back()->with('status', 'Produk dihapus.');
    }

    public function status(Request $request, Order $order)
    {
        $next = $request->validate(['status'=>'required|string'])['status'];
        DB::transaction(function () use ($order, $next) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if (!in_array($next, Order::NEXT[$locked->status] ?? [], true)) {
                throw ValidationException::withMessages(['status'=>'Perubahan status ini tidak tersedia.']);
            }
            $locked->status = $next;
            $locked->save();
        });
        return back()->with('status', 'Status pesanan diperbarui.');
    }
}
