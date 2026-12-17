<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $table = 'produk';
    protected $fillable = ['nama_produk', 'foto_produk', 'kategori', 'harga_produk'];

    const GALLERY = [
        'kaos' => [
            'Kaos Lengan Panjang' => 'kaosRaglan002RemovebgPreview1.png',
            'Kaos Lengan Pendek' => 'abee9D98Fc38Cf0297E415Edbf62341.png',
            'Kaos Polo' => 'f1Ca2A4515F76D659F49E16409FremovebgPreview1.png',
        ],
        'kemeja' => [
            'Kemeja Flanel' => 'flanelBiruMerahRemovebgPreview1.png',
            'Kemeja PDL' => 'cozmeedCozmeedHemKemejaPdlMelanoFull04T1Kheelp11.png',
            'Kemeja Lengan Panjang' => 'merekKemejaPolosPria4RemovebgPreview2.png',
            'Kemeja Lengan Pendek' => 'kemeja007RemovebgPreview2.png',
        ],
        'jaket' => [
            'Jaket Hoodie' => 'fqmegaHoodieWeek33Bikbok2992999RemovebgPreview1.png',
            'Jaket Parca' => 'tpz2CuvXkRemovebgPreview1.png',
            'Jaket Harrington' => 'ftx5TjAel1.jpeg',
            'Jaket Blouso' => 'fc5F40Bb14390092B5Cae1Cec0D94EeRemovebgPreview1.png',
        ],
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_produk');
    }

    public function getImageAttribute()
    {
        if (Str::startsWith($this->foto_produk, 'products/')) {
            return route('products.photo', $this);
        }
        $file = self::GALLERY[$this->kategori][$this->nama_produk] ?? basename($this->foto_produk);
        return asset('assets/images/'.(is_file(public_path('assets/images/'.$file)) ? $file : 'assortmentTshirts1.jpeg'));
    }
}
