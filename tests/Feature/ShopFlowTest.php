<?php

namespace Tests\Feature;

use App\Mail\OrderPlaced;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_herkes_anasayfa_ve_urunleri_gorebilir(): void
    {
        $this->get('/')->assertOk();

        $product = Product::first();
        $this->get(route('product.show', $product))->assertOk()->assertSee($product->name);
        $this->get(route('category.show', $product->category))->assertOk();
    }

    public function test_misafir_sepete_ekler_ama_odeme_icin_girise_yonlendirilir(): void
    {
        $product = Product::where('stock', '>', 0)->first();

        $this->post(route('cart.add', $product))->assertRedirect();
        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_giris_yapan_kullanici_siparis_olusturur_ve_stok_duser(): void
    {
        Mail::fake();

        $user = User::where('email', 'musteri@alba.test')->first();
        $product = Product::where('stock', '>', 5)->first();
        $stokOnce = $product->stock;

        $this->actingAs($user);

        $this->post(route('cart.add', $product), ['qty' => 2])->assertRedirect();
        $this->get(route('checkout.index'))->assertOk();

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Ahmet Yılmaz',
            'customer_email' => 'ahmet@example.com',
            'customer_phone' => '05551112233',
            'shipping_address' => 'Test Mah. No:1',
            'city' => 'İstanbul',
            'district' => 'Kadıköy',
            'payment_method' => 'bank_transfer',
        ]);

        $order = Order::latest()->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame($user->id, $order->user_id);
        $this->assertCount(1, $order->items);
        $this->assertEquals((float) $product->price * 2, (float) $order->subtotal);
        $this->assertEquals(round((float) $order->subtotal * 1.20, 2), (float) $order->total);

        // Ödeme alanları
        $this->assertSame('bank_transfer', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);

        // Stok düştü
        $this->assertSame($stokOnce - 2, $product->fresh()->stock);

        // Sipariş onay e-postası gönderildi
        Mail::assertSent(OrderPlaced::class);

        // Sipariş sayfasında havale/EFT talimatı ve IBAN görünür
        $this->get(route('orders.show', $order))->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Havale');

        $this->get(route('orders.index'))->assertOk()->assertSee($order->order_number);
    }

    public function test_odeme_yontemi_secilmeden_siparis_verilemez(): void
    {
        $user = User::where('email', 'musteri@alba.test')->first();
        $product = Product::where('stock', '>', 0)->first();

        $this->actingAs($user);
        $this->post(route('cart.add', $product))->assertRedirect();

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test',
            'customer_email' => 'test@example.com',
            'customer_phone' => '05551112233',
            'shipping_address' => 'Adres',
            'city' => 'İstanbul',
        ])->assertSessionHasErrors('payment_method');
    }

    public function test_anasayfada_banner_gorunur(): void
    {
        $this->get('/')->assertOk()->assertSee('Hidrolik Sistemde Güç');
    }

    public function test_sepet_ajax_json_doner_ve_canli_guncellenir(): void
    {
        $product = Product::where('stock', '>', 5)->first();

        // Ekle
        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['ok' => true])
            ->assertJsonPath('cart.count', 2)
            ->assertJsonPath("cart.items.{$product->id}.qty", 2);

        // Güncelle
        $this->patchJson(route('cart.update', $product->id), ['qty' => 5])
            ->assertOk()
            ->assertJsonPath('cart.count', 5)
            ->assertJsonPath("cart.items.{$product->id}.qty", 5);

        // Sil
        $this->deleteJson(route('cart.remove', $product->id))
            ->assertOk()
            ->assertJsonPath('cart.count', 0);
    }

    public function test_stok_yok_urun_ajax_hata_doner(): void
    {
        $product = Product::where('stock', 0)->first() ?? tap(Product::first())->update(['stock' => 0]);

        $this->postJson(route('cart.add', $product))
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
    }

    public function test_admin_panele_sadece_admin_erisir(): void
    {
        $customer = User::where('email', 'musteri@alba.test')->first();
        $admin = User::where('email', 'admin@alba.test')->first();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_kaynak_sayfalari_render_olur(): void
    {
        $admin = User::where('email', 'admin@alba.test')->first();
        $this->actingAs($admin);

        $product = Product::first();
        $urls = [
            '/admin/products', '/admin/categories', '/admin/brands', '/admin/orders', '/admin/banners',
            '/admin/products/create', '/admin/categories/create', '/admin/brands/create', '/admin/banners/create',
            '/admin/products/'.$product->getRouteKey().'/edit',
        ];
        $statuses = [];
        foreach ($urls as $url) {
            $statuses[$url] = $this->get($url)->getStatusCode();
        }
        $this->assertSame(
            array_fill_keys($urls, 200),
            $statuses,
            'Durumlar: '.json_encode($statuses, JSON_UNESCAPED_SLASHES)
        );
    }

    public function test_arama_onerileri_json_doner(): void
    {
        // Eşleşen ürünler döner
        $response = $this->getJson(route('search.suggest', ['q' => 'Pompa']))
            ->assertOk()
            ->assertJsonStructure(['results' => [['name', 'url', 'image_url', 'sku', 'brand', 'price']]]);

        $this->assertNotEmpty($response->json('results'));

        // 2 karakterden kısa terim boş döner
        $this->getJson(route('search.suggest', ['q' => 'a']))
            ->assertOk()
            ->assertJsonPath('results', []);
    }

    public function test_arama_onerisinde_kapaliyken_fiyat_null(): void
    {
        \App\Models\Setting::put('shopping_enabled', '0');

        $results = $this->getJson(route('search.suggest', ['q' => 'Pompa']))->assertOk()->json('results');

        $this->assertNotEmpty($results);
        $this->assertNull($results[0]['price']);
    }

    public function test_admin_site_ayarlari_sayfasi_acilir(): void
    {
        $admin = User::where('email', 'admin@alba.test')->first();

        $this->actingAs($admin)
            ->get('/admin/manage-settings')
            ->assertOk()
            ->assertSee('Site Ayarları')
            ->assertSee('WhatsApp');
    }

    public function test_alisveris_acikken_sepete_ekle_gorunur(): void
    {
        \App\Models\Setting::put('shopping_enabled', '1');

        $this->get('/')->assertOk()->assertSee('Sepete Ekle');

        $product = Product::where('stock', '>', 0)->first();
        $this->get(route('product.show', $product))->assertOk()->assertSee('Sepete Ekle');
    }

    public function test_alisveris_kapaliyken_teklif_al_ve_whatsapp_gorunur(): void
    {
        \App\Models\Setting::put('shopping_enabled', '0');
        \App\Models\Setting::put('whatsapp_number', '905551112233');

        $this->get('/')->assertOk()
            ->assertSee('Teklif Al')
            ->assertSee('wa.me/905551112233')
            ->assertSee('Fiyat için teklif alın')
            ->assertDontSee('Sepete Ekle')
            ->assertDontSee('₺'); // fiyat gizli

        $product = Product::first();
        $this->get(route('product.show', $product))->assertOk()
            ->assertSee('Teklif Al')
            ->assertDontSee('₺');
    }

    public function test_alisveris_kapaliyken_sepet_ve_checkout_engellenir(): void
    {
        \App\Models\Setting::put('shopping_enabled', '0');
        $product = Product::first();

        $this->get(route('cart.index'))->assertRedirect(route('home'));
        $this->postJson(route('cart.add', $product))->assertStatus(403);

        $user = User::where('email', 'musteri@alba.test')->first();
        $this->actingAs($user)->get(route('checkout.index'))->assertRedirect(route('home'));
    }
}
