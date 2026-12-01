<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Genel Bilgiler')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Ürün Adı')
                            ->required()
                            ->columnSpanFull()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->label('URL (slug)')
                            ->unique(ignoreRecord: true)
                            ->helperText('Boş bırakılırsa otomatik oluşturulur.'),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->options(fn () => static::categoryOptions())
                            ->searchable()
                            ->required(),
                        Select::make('brand_id')
                            ->label('Makine Markası')
                            ->options(fn () => Brand::orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('— Marka Seçin —'),
                        Select::make('condition')
                            ->label('Durum')
                            ->options(Product::CONDITIONS)
                            ->default('original')
                            ->required(),
                        TextInput::make('sku')
                            ->label('Stok Kodu (SKU)'),
                        TextInput::make('oem_number')
                            ->label('OEM / Parça No'),
                        Textarea::make('short_description')
                            ->label('Kısa Açıklama')
                            ->rows(2)
                            ->columnSpanFull()
                            ->maxLength(500),
                        RichEditor::make('description')
                            ->label('Detaylı Açıklama')
                            ->columnSpanFull(),
                    ]),

                Section::make('Fiyat & Stok')
                    ->columns(3)
                    ->schema([
                        TextInput::make('price')
                            ->label('Satış Fiyatı')
                            ->numeric()
                            ->prefix('₺')
                            ->required()
                            ->default(0),
                        TextInput::make('compare_at_price')
                            ->label('Liste Fiyatı (üstü çizili)')
                            ->numeric()
                            ->prefix('₺')
                            ->helperText('İndirim göstermek için.'),
                        TextInput::make('stock')
                            ->label('Stok Adedi')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('unit')
                            ->label('Birim')
                            ->default('Adet'),
                        TextInput::make('weight')
                            ->label('Ağırlık (kg)')
                            ->numeric(),
                        TextInput::make('sort_order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0),
                    ]),

                Section::make('Görseller')
                    ->schema([
                        Repeater::make('images')
                            ->label('Ürün Görselleri')
                            ->relationship('images')
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Görsel')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products')
                                    ->imageEditor()
                                    ->required(),
                                Toggle::make('is_primary')
                                    ->label('Ana görsel'),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->addActionLabel('Görsel Ekle'),
                    ]),

                Section::make('Uyumlu Makineler')
                    ->schema([
                        Repeater::make('compatibilities')
                            ->label('Uyumluluk Listesi')
                            ->relationship('compatibilities')
                            ->schema([
                                TextInput::make('machine_brand')
                                    ->label('Makine Markası')
                                    ->placeholder('Örn: Caterpillar')
                                    ->required(),
                                TextInput::make('machine_model')
                                    ->label('Model')
                                    ->placeholder('Örn: 320D')
                                    ->required(),
                                TextInput::make('note')
                                    ->label('Not'),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->addActionLabel('Uyumluluk Ekle'),
                    ])
                    ->collapsed(),

                Section::make('Yayın')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktif (sitede görünsün)')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Öne Çıkan Ürün'),
                    ]),
            ]);
    }

    /** Kategori seçeneklerini hiyerarşik (girintili) olarak döndürür. */
    public static function categoryOptions(): array
    {
        $options = [];
        $roots = Category::with('children.children.children')->roots()->orderBy('name')->get();
        $walk = function ($categories, $depth) use (&$walk, &$options) {
            foreach ($categories as $category) {
                $options[$category->id] = str_repeat('— ', $depth).$category->name;
                if ($category->children->isNotEmpty()) {
                    $walk($category->children, $depth + 1);
                }
            }
        };
        $walk($roots, 0);

        return $options;
    }
}
