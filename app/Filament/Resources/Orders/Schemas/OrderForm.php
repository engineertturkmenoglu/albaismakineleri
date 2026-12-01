<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sipariş Durumu')
                    ->columns(2)
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Sipariş No')
                            ->disabled(),
                        Select::make('status')
                            ->label('Sipariş Durumu')
                            ->options(Order::STATUSES)
                            ->required()
                            ->native(false),
                        Select::make('payment_method')
                            ->label('Ödeme Yöntemi')
                            ->options(Order::PAYMENT_METHODS)
                            ->disabled(),
                        Select::make('payment_status')
                            ->label('Ödeme Durumu')
                            ->options(Order::PAYMENT_STATUSES)
                            ->required()
                            ->native(false)
                            ->helperText('Havale/EFT onayında "Ödendi" yapın.'),
                    ]),

                Section::make('Müşteri Bilgileri')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')->label('Ad Soyad'),
                        TextInput::make('customer_email')->label('E-posta'),
                        TextInput::make('customer_phone')->label('Telefon'),
                        TextInput::make('company')->label('Firma'),
                        TextInput::make('tax_office')->label('Vergi Dairesi'),
                        TextInput::make('tax_number')->label('Vergi No'),
                    ]),

                Section::make('Teslimat')
                    ->columns(2)
                    ->schema([
                        Textarea::make('shipping_address')->label('Adres')->columnSpanFull()->rows(2),
                        TextInput::make('city')->label('İl'),
                        TextInput::make('district')->label('İlçe'),
                        Textarea::make('note')->label('Sipariş Notu')->columnSpanFull()->rows(2),
                    ]),

                Section::make('Ürünler')
                    ->schema([
                        Repeater::make('items')
                            ->label('Sipariş Kalemleri')
                            ->relationship('items')
                            ->schema([
                                TextInput::make('name')->label('Ürün')->columnSpan(2),
                                TextInput::make('sku')->label('SKU'),
                                TextInput::make('quantity')->label('Adet')->numeric(),
                                TextInput::make('price')->label('Birim Fiyat')->numeric()->prefix('₺'),
                                TextInput::make('subtotal')->label('Ara Toplam')->numeric()->prefix('₺'),
                            ])
                            ->columns(3)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false),
                    ]),

                Section::make('Tutarlar')
                    ->columns(4)
                    ->schema([
                        TextInput::make('subtotal')->label('Ara Toplam')->numeric()->prefix('₺')->disabled(),
                        TextInput::make('tax')->label('KDV')->numeric()->prefix('₺')->disabled(),
                        TextInput::make('shipping')->label('Kargo')->numeric()->prefix('₺')->disabled(),
                        TextInput::make('total')->label('Genel Toplam')->numeric()->prefix('₺')->disabled(),
                    ]),
            ]);
    }
}
