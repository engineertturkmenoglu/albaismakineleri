<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Kullanıcılar ---
        User::updateOrCreate(['email' => 'admin@alba.test'], [
            'name' => 'Alba Yönetici',
            'password' => Hash::make('sifre1234'),
            'phone' => '0212 000 00 00',
            'company' => 'Alba İş Makineleri A.Ş.',
            'is_admin' => true,
        ]);

        User::updateOrCreate(['email' => 'musteri@alba.test'], [
            'name' => 'Ahmet Yılmaz',
            'password' => Hash::make('sifre1234'),
            'phone' => '0555 111 22 33',
            'company' => 'Yılmaz İnşaat Ltd.',
            'is_admin' => false,
        ]);

        // --- Markalar ---
        $brandNames = ['Caterpillar', 'Komatsu', 'Volvo', 'Hitachi', 'JCB', 'Hyundai', 'Doosan', 'Liebherr', 'Case', 'New Holland', 'Kubota', 'Bobcat'];
        $brands = [];
        foreach ($brandNames as $i => $name) {
            $brands[$name] = Brand::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        // --- Kategori ağacı ---
        $tree = [
            'Hidrolik Sistem' => ['Hidrolik Pompalar', 'Hidrolik Silindirler', 'Hidrolik Valfler', 'Hortum & Rekorlar'],
            'Motor Parçaları' => ['Piston & Segman', 'Turbo Şarj', 'Enjektörler', 'Su Pompaları'],
            'Yürüyüş Takımı' => ['Paletler', 'Makaralar', 'Cer Dişlileri', 'Bijon & Somun'],
            'Filtreler' => ['Yağ Filtreleri', 'Yakıt Filtreleri', 'Hava Filtreleri', 'Hidrolik Filtreler'],
            'Elektrik Sistemi' => ['Marş Motorları', 'Alternatörler', 'Sensörler'],
            'Fren & Debriyaj' => ['Fren Balataları', 'Debriyaj Setleri'],
            'Şanzıman & Aktarma' => ['Dişli Grupları', 'Diferansiyel'],
            'Kabin & Kaporta' => ['Camlar', 'Koltuklar', 'Aynalar'],
        ];

        $leafCategories = [];
        $sort = 0;
        foreach ($tree as $parentName => $children) {
            $parent = Category::updateOrCreate(['slug' => Str::slug($parentName)], [
                'name' => $parentName,
                'is_active' => true,
                'sort_order' => $sort++,
            ]);
            $csort = 0;
            foreach ($children as $childName) {
                $child = Category::updateOrCreate(['slug' => Str::slug($childName)], [
                    'name' => $childName,
                    'parent_id' => $parent->id,
                    'is_active' => true,
                    'sort_order' => $csort++,
                ]);
                $leafCategories[$childName] = $child;
            }
        }

        // --- Ürünler ---
        $catalog = [
            ['Hidrolik Pompalar', 'Ana Hidrolik Pompa', 'HP', 'Caterpillar', ['320D', '323D', '325D'], 48500, 62000, 8],
            ['Hidrolik Pompalar', 'Pilot Hidrolik Pompa', 'PHP', 'Komatsu', ['PC200-8', 'PC220-8'], 27500, null, 5],
            ['Hidrolik Silindirler', 'Bom Silindiri Komple', 'BSK', 'Volvo', ['EC210', 'EC240'], 34900, 39900, 4],
            ['Hidrolik Silindirler', 'Kova Silindiri', 'KVS', 'Hitachi', ['ZX200', 'ZX240'], 22750, null, 6],
            ['Hidrolik Valfler', 'Ana Kontrol Valfi', 'AKV', 'Caterpillar', ['320D'], 41200, null, 3],
            ['Hortum & Rekorlar', 'Yüksek Basınç Hidrolik Hortum 1/2"', 'YBH', null, [], 780, 950, 120],
            ['Piston & Segman', 'Piston Segman Takımı', 'PST', 'Komatsu', ['6D107', '6D114'], 6450, null, 15],
            ['Turbo Şarj', 'Turbo Şarj Komple', 'TSK', 'JCB', ['JS200', 'JS220'], 18900, 21500, 7],
            ['Enjektörler', 'Common Rail Enjektör', 'CRE', 'Volvo', ['D6E', 'D7E'], 5980, null, 20],
            ['Su Pompaları', 'Devirdaim Su Pompası', 'DSP', 'Hyundai', ['R210', 'R220'], 3250, 3900, 18],
            ['Paletler', 'Çelik Palet Zinciri', 'CPZ', 'Caterpillar', ['D6', 'D7'], 28500, null, 6],
            ['Makaralar', 'Alt Makara (Taşıyıcı)', 'AMK', 'Komatsu', ['D65', 'D85'], 4150, null, 30],
            ['Makaralar', 'Üst Makara', 'UMK', 'Hitachi', ['ZX330'], 3850, 4500, 24],
            ['Cer Dişlileri', 'Cer Dişlisi (Sprocket)', 'CDS', 'Volvo', ['EC300', 'EC350'], 9750, null, 10],
            ['Bijon & Somun', 'Palet Bijon Somun Seti', 'PBS', null, [], 640, null, 200],
            ['Yağ Filtreleri', 'Motor Yağ Filtresi', 'MYF', 'Caterpillar', ['C7', 'C9'], 340, 420, 300],
            ['Yakıt Filtreleri', 'Yakıt Filtre Seti', 'YFS', 'Komatsu', ['PC200-8'], 520, null, 250],
            ['Hava Filtreleri', 'Hava Filtresi (İç+Dış)', 'HFD', 'Volvo', ['EC210', 'EC290'], 890, 1050, 180],
            ['Hidrolik Filtreler', 'Hidrolik Dönüş Filtresi', 'HDF', 'Hitachi', ['ZX200'], 720, null, 160],
            ['Marş Motorları', 'Marş Motoru 24V', 'MM24', 'Doosan', ['DX225', 'DX300'], 7850, 9200, 12],
            ['Alternatörler', 'Alternatör 24V 80A', 'ALT', 'Caterpillar', ['320D', 'C9'], 5450, null, 14],
            ['Sensörler', 'Hidrolik Basınç Sensörü', 'HBS', 'Komatsu', ['PC300'], 1280, null, 40],
            ['Fren Balataları', 'Fren Balata Seti', 'FBS', 'JCB', ['3CX', '4CX'], 1650, 1950, 60],
            ['Debriyaj Setleri', 'Debriyaj Baskı Balata Seti', 'DBS', 'New Holland', ['B90', 'B110'], 4300, null, 22],
            ['Dişli Grupları', 'Şanzıman Dişli Grubu', 'SDG', 'Liebherr', ['A904', 'A912'], 15600, null, 5],
            ['Camlar', 'Ön Kabin Camı', 'OKC', 'Caterpillar', ['320D'], 2450, 2900, 16],
            ['Koltuklar', 'Amortisörlü Operatör Koltuğu', 'AOK', null, [], 8900, 10500, 9],
            ['Aynalar', 'Yan Dikiz Aynası', 'YDA', 'Kubota', ['KX080'], 420, null, 75],
        ];

        foreach ($catalog as $i => [$catName, $name, $skuPrefix, $brandName, $models, $price, $compare, $stock]) {
            $condition = $compare ? 'original' : (($i % 3 === 0) ? 'aftermarket' : 'original');

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name).'-'.strtolower($skuPrefix)],
                [
                    'category_id' => $leafCategories[$catName]->id,
                    'brand_id' => $brandName ? $brands[$brandName]->id : null,
                    'name' => $name,
                    'sku' => $skuPrefix.'-'.str_pad((string) ($i + 1001), 4, '0', STR_PAD_LEFT),
                    'oem_number' => strtoupper(Str::random(3)).'-'.rand(1000, 9999).rand(10, 99),
                    'price' => $price,
                    'compare_at_price' => $compare,
                    'stock' => $stock,
                    'condition' => $condition,
                    'short_description' => $name.', iş makineleriniz için yüksek kaliteli ve dayanıklı bir yedek parçadır. Uzun ömürlü kullanım için üretilmiştir.',
                    'description' => '<p><strong>'.$name.'</strong> — orijinal kalite standartlarında üretilmiş, uzun ömürlü bir üründür.</p><ul><li>Yüksek dayanıklılık</li><li>OEM uyumlu ölçüler</li><li>Kolay montaj</li></ul><p>Stoklarımızda mevcuttur, aynı gün kargo imkanı sunulmaktadır.</p>',
                    'weight' => rand(1, 80),
                    'is_active' => true,
                    'is_featured' => $i < 8,
                    'sort_order' => $i,
                ]
            );

            // Uyumluluklar
            $product->compatibilities()->delete();
            if ($brandName && $models) {
                foreach ($models as $model) {
                    $product->compatibilities()->create([
                        'machine_brand' => $brandName,
                        'machine_model' => $model,
                    ]);
                }
            }
        }

        // --- Katalog zenginleştirme (kategori başına ek ürünler) ---
        $brandModels = [
            'Caterpillar' => ['320D', '323D', '325D', '330D', '336D', '349D'],
            'Komatsu' => ['PC200-8', 'PC220-8', 'PC300-8', 'PC350', 'PC400'],
            'Volvo' => ['EC210', 'EC240', 'EC290', 'EC300', 'EC350'],
            'Hitachi' => ['ZX200', 'ZX240', 'ZX330', 'ZX350'],
            'JCB' => ['JS200', 'JS220', '3CX', '4CX'],
            'Hyundai' => ['R210', 'R220', 'R290', 'R300'],
            'Doosan' => ['DX225', 'DX300', 'DX340'],
            'Liebherr' => ['A904', 'A912', 'R924'],
            'Case' => ['CX210', 'CX240', 'CX300'],
            'New Holland' => ['E215', 'E245', 'B110'],
        ];
        $brandCycle = array_keys($brandModels);

        // leaf => [[ad, minFiyat, maxFiyat], ...]
        $templates = [
            'Hidrolik Pompalar' => [['Tandem Hidrolik Pompa', 35000, 52000], ['Dişli Tip Hidrolik Pompa', 7500, 12000], ['Yürüyüş Motoru Pompası', 26000, 38000]],
            'Hidrolik Silindirler' => [['Arm (Kol) Silindiri', 24000, 33000], ['Stick Silindiri', 21000, 29000], ['Dozer Bıçak Silindiri', 18000, 26000]],
            'Hidrolik Valfler' => [['Yön Kontrol Valfi', 9500, 15000], ['Solenoid Valf', 3200, 5200], ['Basınç Emniyet Valfi', 2100, 3400]],
            'Hortum & Rekorlar' => [['Hidrolik Rekor Seti', 350, 700, true], ['Yüksek Basınç Hortum 3/4"', 900, 1400, true], ['Kauçuk Hidrolik Hortum 1"', 1100, 1700, true]],
            'Piston & Segman' => [['Motor Piston Takımı', 5200, 8800], ['Segman Seti', 1800, 3200], ['Gömlek + Piston Kiti', 7200, 11000]],
            'Turbo Şarj' => [['Turbo Kartuşu', 6500, 9500], ['Turbo Aktüatörü', 3200, 4800], ['Turbo Conta Seti', 450, 850, true]],
            'Enjektörler' => [['Enjektör Memesi', 1200, 2400], ['Enjektör Pompası', 9500, 15000], ['Enjektör Onarım Kiti', 700, 1300]],
            'Su Pompaları' => [['Devirdaim Pompası', 2800, 4200], ['Su Pompası Onarım Kiti', 600, 1100], ['Termostat + Pompa Seti', 1400, 2200]],
            'Paletler' => [['Lastik Palet', 9500, 16000], ['Çelik Yürüyüş Takımı', 26000, 42000], ['Palet Pabucu (Grouser)', 1800, 3200]],
            'Makaralar' => [['Alt Makara', 3500, 5200], ['Üst Taşıyıcı Makara', 3200, 4800], ['Gergi Makarası (Idler)', 6500, 9500]],
            'Cer Dişlileri' => [['Cer Dişlisi (Sprocket)', 8500, 13500], ['Segment Dişli', 4200, 6800]],
            'Bijon & Somun' => [['Palet Bijonu (Adet)', 45, 120, true], ['Somun Seti (20 Adet)', 380, 650, true]],
            'Yağ Filtreleri' => [['Motor Yağ Filtresi', 280, 520, true], ['Şanzıman Yağ Filtresi', 420, 780, true]],
            'Yakıt Filtreleri' => [['Yakıt Filtresi', 320, 560, true], ['Su Ayırıcı Filtre', 480, 820, true], ['Yakıt Ön Filtresi', 260, 460, true]],
            'Hava Filtreleri' => [['Hava Filtresi (İç)', 420, 720, true], ['Hava Filtresi (Dış)', 520, 880, true], ['Kabin Polen Filtresi', 180, 340, true]],
            'Hidrolik Filtreler' => [['Hidrolik Dönüş Filtresi', 600, 980, true], ['Pilot Filtre', 380, 640, true], ['Emme Filtresi', 520, 860, true]],
            'Marş Motorları' => [['Marş Motoru 24V', 6500, 9800], ['Marş Dişlisi (Bendix)', 850, 1500]],
            'Alternatörler' => [['Alternatör 24V 60A', 4200, 6500], ['Alternatör Konjektörü', 480, 850]],
            'Sensörler' => [['Yağ Basınç Sensörü', 650, 1200], ['Hararet Sensörü', 480, 900], ['Devir (RPM) Sensörü', 720, 1400]],
            'Fren Balataları' => [['Ön Fren Balata Seti', 1200, 2200], ['Fren Diski', 1800, 3200]],
            'Debriyaj Setleri' => [['Debriyaj Baskı Seti', 3800, 6200], ['Debriyaj Bilyası', 600, 1100]],
            'Dişli Grupları' => [['Planet Dişli Grubu', 9500, 16000], ['Şanzıman Dişli Seti', 12000, 19000]],
            'Diferansiyel' => [['Diferansiyel Grubu', 14000, 22000], ['Diferansiyel Onarım Kiti', 3200, 5400]],
            'Camlar' => [['Ön Kabin Camı', 2200, 3400, true], ['Yan Kabin Camı', 1200, 2100, true], ['Tavan Camı', 1600, 2600, true]],
            'Koltuklar' => [['Operatör Koltuğu', 7500, 11000], ['Koltuk Amortisörü', 1400, 2400]],
            'Aynalar' => [['Yan Ayna', 350, 650, true], ['Geniş Açı Aynası', 420, 780, true]],
        ];

        $g = 0;
        foreach ($templates as $catName => $items) {
            foreach ($items as $tpl) {
                [$name, $min, $max] = $tpl;
                $generic = $tpl[3] ?? false;

                // Marka ata (jenerik ürünlerin bir kısmı muadil/markasız)
                $brandName = ($generic && $g % 2 === 0) ? null : $brandCycle[$g % count($brandCycle)];
                $models = $brandName ? collect($brandModels[$brandName])->shuffle()->take(rand(2, 3))->values()->all() : [];

                $price = rand($min, $max);
                $hasDiscount = $g % 4 === 0;
                $compare = $hasDiscount ? (int) round($price * 1.18) : null;
                $condition = $brandName ? ($g % 3 === 0 ? 'aftermarket' : 'original') : 'aftermarket';

                $product = $this->makeProduct(
                    $leafCategories[$catName]->id,
                    $brandName ? $brands[$brandName]->id : null,
                    $name,
                    Str::slug($name.'-'.($brandName ?? 'muadil')).'-g'.$g,
                    'ALB-'.str_pad((string) ($g + 2001), 4, '0', STR_PAD_LEFT),
                    $price,
                    $compare,
                    rand(0, 12) === 0 ? 0 : rand(3, 240),
                    $condition,
                    $g % 11 === 0,
                    100 + $g,
                );

                $product->compatibilities()->delete();
                foreach ($models as $model) {
                    $product->compatibilities()->create(['machine_brand' => $brandName, 'machine_model' => $model]);
                }

                $g++;
            }
        }

        // Anasayfa bannerları (görselsiz kayıtlar; görseller ProductImageSeeder'da eklenir)
        $banners = [
            ['Hidrolik Sistemde Güç ve Güven', 'Pompa, silindir ve valflerde orijinal kalite', '/kategori/hidrolik-sistem', 'İncele'],
            ['Filtrelerde %20 İndirim', 'Yağ, yakıt ve hava filtrelerinde kampanya', '/kategori/filtreler', 'Fırsatları Gör'],
        ];
        foreach ($banners as $i => [$title, $subtitle, $url, $btn]) {
            \App\Models\Banner::updateOrCreate(['title' => $title], [
                'subtitle' => $subtitle,
                'link_url' => $url,
                'button_text' => $btn,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        // Site ayarları (varsayılan: alışveriş açık)
        \App\Models\Setting::put('shopping_enabled', '1');
        \App\Models\Setting::put('whatsapp_number', '905551112233');
        \App\Models\Setting::put('whatsapp_message', 'Merhaba, aşağıdaki ürün için teklif almak istiyorum:');

        // Ürün/banner görselleri ve örnek siparişler (testlerde atlanır)
        if (! app()->runningUnitTests()) {
            $this->call(ProductImageSeeder::class);
            $this->call(BannerImageSeeder::class);
            $this->call(DemoOrderSeeder::class);
        }
    }

    private function makeProduct(
        int $categoryId,
        ?int $brandId,
        string $name,
        string $slug,
        string $sku,
        int $price,
        ?int $compare,
        int $stock,
        string $condition,
        bool $featured,
        int $sort,
    ): Product {
        return Product::updateOrCreate(['slug' => $slug], [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'name' => $name,
            'sku' => $sku,
            'oem_number' => strtoupper(Str::random(3)).'-'.rand(1000, 9999).rand(10, 99),
            'price' => $price,
            'compare_at_price' => $compare,
            'stock' => $stock,
            'condition' => $condition,
            'short_description' => $name.', iş makineleriniz için yüksek kaliteli ve dayanıklı bir yedek parçadır. Orijinal ölçülere uygun üretilmiştir.',
            'description' => '<p><strong>'.e($name).'</strong> — dayanıklı ve OEM uyumlu bir üründür.</p><ul><li>Yüksek dayanıklılık</li><li>OEM uyumlu ölçüler</li><li>Kolay montaj</li></ul><p>Stoklarımızda mevcuttur, aynı gün kargo imkanı sunulmaktadır.</p>',
            'weight' => rand(1, 80),
            'is_active' => true,
            'is_featured' => $featured,
            'sort_order' => $sort,
        ]);
    }
}
