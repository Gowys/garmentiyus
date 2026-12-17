<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RestoreGarmentCheckout extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user');
            });
        }
        if (!Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table) {
                $table->id();
                $table->string('nama_produk');
                $table->string('kategori');
                $table->string('foto_produk');
                $table->unsignedInteger('harga_produk');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_produk')->constrained('produk');
                $table->foreignId('id_user')->constrained('users');
                $table->string('lainnya');
                $table->string('foto_pesanan');
                foreach (['small', 'medium', 'large', 'xlarge'] as $size) {
                    $table->unsignedInteger($size);
                }
                $table->decimal('total', 16, 2);
                $table->string('status');
                $table->timestamps();
            });
        } elseif (DB::getDriverName() === 'mysql') {
            // The 2024 dump limits totals to Rp999,999.99.
            DB::statement('ALTER TABLE pesanan MODIFY total DECIMAL(16,2) NOT NULL');
        }

        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kain')->nullable();
            $table->unsignedInteger('harga_satuan')->nullable();
            $table->string('nama_produk')->nullable();
            $table->string('metode')->nullable();
            $table->string('bukti')->nullable();
            $table->softDeletes();
        });

        // Existing prices take precedence over starting prices in the mockups.
        $catalog = [
            'kaos' => ['Kaos Lengan Panjang'=>50000, 'Kaos Lengan Pendek'=>45000, 'Kaos Polo'=>30000],
            'kemeja' => ['Kemeja Lengan Panjang'=>75000, 'Kemeja Lengan Pendek'=>50000],
            'jaket' => ['Jaket Hoodie'=>100000, 'Jaket Parca'=>100000, 'Jaket Harrington'=>100000, 'Jaket Blouso'=>100000],
        ];
        foreach ($catalog as $category => $products) {
            foreach ($products as $name => $price) {
                if (!DB::table('produk')->where('nama_produk', $name)->exists()) {
                    DB::table('produk')->insert([
                        'nama_produk'=>$name, 'kategori'=>$category, 'harga_produk'=>$price,
                        'foto_produk'=>App\Models\Product::GALLERY[$category][$name],
                        'created_at'=>now(), 'updated_at'=>now(),
                    ]);
                }
            }
        }
    }

    public function down()
    {
        // Keep the imported tables, catalog and expanded total precision.
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn(['kain', 'harga_satuan', 'nama_produk', 'metode', 'bukti', 'deleted_at']);
        });
    }
}
