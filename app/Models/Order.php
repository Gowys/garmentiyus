<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    const SIZES = ['small'=>'Small', 'medium'=>'Medium', 'large'=>'Large', 'xlarge'=>'Extra Large'];
    const FABRICS = ['Japan Drill'=>'japanDrill1.jpeg', 'Tropical Drill'=>'tropicalDrill.jpeg'];
    const LABELS = [
        'pending'=>'Belum dibayar', 'not paid'=>'Belum dibayar', 'review'=>'Menunggu konfirmasi',
        'paid'=>'Lunas', 'processing'=>'Diproduksi', 'deliver'=>'Dikirim', 'finish'=>'Selesai',
        'cancelled'=>'Dibatalkan',
    ];
    const NEXT = [
        'review'=>['paid','not paid'], 'paid'=>['processing'], 'processing'=>['deliver'], 'deliver'=>['finish'],
    ];

    protected $table = 'pesanan';
    protected $guarded = ['id'];
    protected $casts = ['lainnya'=>'array', 'id_user'=>'integer'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_produk');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function editable()
    {
        return in_array($this->status, ['pending', 'not paid'], true);
    }

    public function getQuantityAttribute()
    {
        return $this->small + $this->medium + $this->large + $this->xlarge;
    }

    public function getAmountAttribute()
    {
        // Older rows sometimes contain a piece count instead of money.
        if (!$this->harga_satuan && $this->editable()) {
            return $this->quantity * $this->product->harga_produk;
        }
        return (int) $this->total;
    }

    public function getLabelAttribute()
    {
        return self::LABELS[$this->status] ?? $this->status;
    }

    public function getTitleAttribute()
    {
        return $this->nama_produk ?: $this->product->nama_produk;
    }
}
