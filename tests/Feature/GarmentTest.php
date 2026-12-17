<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GarmentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite', 'database.connections.sqlite.database'=>':memory:']);
        $this->artisan('migrate')->assertExitCode(0);
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_account_and_password_recovery()
    {
        $this->get('/dashboard')->assertRedirect('/loginpage');
        $this->get('/registerpage')->assertOk()->assertSee('name="name"',false);
        $email = 'client@example.test';
        Notification::fake();
        $this->post('/registerpage', ['email'=>$email,'name'=>'Client','password'=>'first-secret','role'=>'admin'])
            ->assertRedirect('/dashboard');
        $this->assertSame('user', auth()->user()->role);
        $client = auth()->user();
        $verification = Notification::sent($client, VerifyEmail::class)->first()->toMail($client)->actionUrl;
        $this->get($verification.'&extra=1')->assertForbidden();
        $this->get($verification)->assertRedirect('/dashboard');
        $this->assertTrue($client->refresh()->hasVerifiedEmail());
        $this->get('/dashboard')->assertOk()->assertSee('MANG IYUS');
        $this->post('/logout')->assertRedirect('/loginpage');
        $this->post('/forgotpasswordpage', compact('email'))->assertSessionHas('status');
        $user = User::firstOrFail();
        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->get($notification->toMail($user)->actionUrl)->assertOk()->assertSee($notification->token);
        $body = ['email'=>$email,'token'=>$notification->token,'password'=>'updated-secret','password_confirmation'=>'updated-secret'];
        $this->post('/reset-password', $body)->assertRedirect('/loginpage');
        $this->post('/reset-password', $body)->assertSessionHasErrors('email');
        $this->post('/loginpage', ['email'=>$email,'password'=>'first-secret'])->assertSessionHasErrors('email');
        $this->post('/loginpage', ['email'=>$email,'password'=>'updated-secret'])->assertRedirect('/dashboard');
    }

    public function test_orders_payment_and_access()
    {
        $client = User::factory()->create(['role'=>'user']);
        $other = User::factory()->create(['role'=>'user']);
        $admin = User::factory()->create(['role'=>'admin']);
        $this->actingAs($client);
        foreach (['kaos','kemeja','jaket'] as $category) {
            $this->get('/pesanan-'.$category)->assertOk()->assertSee('Jenis Kain');
        }
        $this->post('/admin/qris')->assertForbidden();
        $product = Product::firstOrFail();
        $data = ['product_id'=>$product->id,'small'=>0,'medium'=>0,'large'=>0,'xlarge'=>0,'extras'=>['bordir'],'kain'=>'Japan Drill','total'=>1];
        $this->post('/orders',$data)->assertSessionHasErrors('small');
        $data['small'] = 40;
        $this->post('/orders',$data + ['design'=>UploadedFile::fake()->image('design.png')])->assertRedirect('/keranjang/1');
        $order = Order::firstOrFail();
        $this->assertSame(['bordir'],$order->lainnya);
        $this->assertSame(40*$product->harga_produk,$order->amount);
        $this->get('/keranjang')->assertOk();
        $this->get('/keranjang/1')->assertOk()->assertSee('QRIS belum tersedia');
        $this->get('/orders/1/edit')->assertOk();
        $this->get('/orders/1/file/desain')->assertOk();
        $data['medium'] = 1;
        $this->patch('/orders/1',$data)->assertRedirect('/keranjang/1');
        $amount = $order->refresh()->amount;
        $this->assertSame(41*$product->harga_produk,$amount);
        $this->actingAs($other)->get('/keranjang/1')->assertForbidden();
        $this->delete('/orders/1')->assertForbidden();
        $this->get('/orders/1/file/desain')->assertForbidden();
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Manajemen Produk');
        $this->post('/admin/qris',['qris'=>UploadedFile::fake()->image('qr.jpg')])->assertSessionHasNoErrors();
        $this->actingAs($client)->get('/qris')->assertOk();
        $this->get('/keranjang/1')->assertOk()->assertSee('Bukti pembayaran');
        $body = ['metode'=>'qris','amount'=>$amount];
        $this->post('/orders/1/bayar',$body)->assertSessionHasErrors('bukti');
        $this->post('/orders/1/bayar',$body+['bukti'=>UploadedFile::fake()->image('proof.png')])->assertRedirect('/keranjang/1');
        $this->assertSame('review',$order->refresh()->status);
        $this->patch('/orders/1',$data)->assertForbidden();
        $this->delete('/orders/1')->assertForbidden();
        $this->patch('/admin/orders/1',['status'=>'paid'])->assertForbidden();
        $this->actingAs($other)->get('/orders/1/file/bukti')->assertForbidden();
        $this->actingAs($admin)->get('/orders/1/file/bukti')->assertOk();
        $this->patch('/admin/orders/1',['status'=>'finish'])->assertSessionHasErrors('status');
        foreach (['paid','processing','deliver','finish'] as $status) {
            $this->patch('/admin/orders/1',compact('status'));
            $this->assertSame($status,$order->refresh()->status);
        }
        $this->actingAs($client)->post('/orders',$data);
        $this->post('/orders/2/bayar',['metode'=>'cash','amount'=>$amount])->assertRedirect('/keranjang/2');
        $this->assertSame('cash',Order::findOrFail(2)->metode);
        $this->post('/orders',$data);
        $this->delete('/orders/3')->assertRedirect('/keranjang');
        $this->assertSoftDeleted('pesanan',['id'=>3]);
    }

    public function test_legacy_quantity_is_never_charged_as_rupiah()
    {
        $client = User::factory()->create(['role'=>'user']);
        $admin = User::factory()->create(['role'=>'admin']);
        $product = Product::firstOrFail();
        $order = Order::create([
            'id_user'=>$client->id, 'id_produk'=>$product->id, 'foto_pesanan'=>'desainkaos.jpg',
            'small'=>1, 'medium'=>2, 'large'=>1, 'xlarge'=>0, 'total'=>4,
            'status'=>'pending', 'lainnya'=>['sablon'],
        ]);
        $this->actingAs($client)->get(route('orders.show',$order))->assertOk()
            ->assertSee('simpan ulang')->assertDontSee('Konfirmasi Pesanan');
        $this->post(route('orders.pay',$order),['amount'=>4,'metode'=>'cash'])->assertSessionHasErrors('amount');
        $this->patch(route('orders.update',$order),[
            'product_id'=>$product->id,'small'=>1,'medium'=>2,'large'=>1,'xlarge'=>0,'kain'=>'Japan Drill',
        ])->assertRedirect(route('orders.show',$order));
        $amount = 4 * $product->harga_produk;
        $product->update(['harga_produk'=>100]);
        $this->assertSame($amount,$order->refresh()->amount);
        $this->post(route('orders.pay',$order),['amount'=>$amount,'metode'=>'cash'])->assertRedirect(route('orders.show',$order));
        $this->actingAs($admin)->patch(route('orders.status',$order),['status'=>'not paid']);
        $this->assertTrue($order->refresh()->editable());
        $this->delete(route('products.destroy',$product))->assertSessionHasErrors('produk');
        $this->assertDatabaseHas('pesanan',['id'=>$order->id,'total'=>$amount]);
    }

    public function test_catalog_crud()
    {
        $this->actingAs(User::factory()->create(['role'=>'admin']));
        $data = ['kategori'=>'kaos','nama_produk'=>'Kaos Uji','harga_produk'=>58000];
        $this->post('/products',$data+['foto'=>UploadedFile::fake()->image('p.jpg')])->assertSessionHasNoErrors();
        $item = Product::where('nama_produk','Kaos Uji')->firstOrFail();
        $this->get($item->image)->assertOk();
        $data['harga_produk'] = 60000;
        $this->patch('/products/'.$item->id,$data)->assertSessionHasNoErrors();
        $this->assertEquals(60000,$item->refresh()->harga_produk);
        $this->delete('/products/'.$item->id);
        $this->assertNull(Product::find($item->id));
    }
}
