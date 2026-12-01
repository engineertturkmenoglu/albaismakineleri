<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Ayarlar';

    protected static ?string $navigationLabel = 'Site Ayarları';

    protected static ?string $title = 'Site Ayarları';

    protected string $view = 'filament.pages.manage-settings';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'shopping_enabled' => Setting::bool('shopping_enabled', true),
            'whatsapp_number' => Setting::get('whatsapp_number'),
            'whatsapp_message' => Setting::get('whatsapp_message', 'Merhaba, aşağıdaki ürün için teklif almak istiyorum:'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Satış Modu')
                    ->description('Alışveriş açıkken müşteriler sepete ekleyip sipariş verebilir. Kapalıyken her ürünün altında "Teklif Al" butonu çıkar ve WhatsApp\'a yönlendirir.')
                    ->schema([
                        Toggle::make('shopping_enabled')
                            ->label('Alışveriş (Sepet & Sipariş) Aktif')
                            ->helperText('Kapalı: sadece katalog + WhatsApp\'tan teklif alma.')
                            ->live(),
                    ]),

                Section::make('WhatsApp Teklif Ayarları')
                    ->description('Alışveriş kapalıyken kullanılır.')
                    ->schema([
                        TextInput::make('whatsapp_number')
                            ->label('WhatsApp Numarası')
                            ->placeholder('905551112233')
                            ->helperText('Ülke koduyla, boşluksuz. Örn: 905551112233')
                            ->tel(),
                        Textarea::make('whatsapp_message')
                            ->label('Mesaj Şablonu')
                            ->rows(2)
                            ->helperText('Ürün adı ve linki mesajın sonuna otomatik eklenir.'),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Kaydet')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::put('shopping_enabled', ! empty($data['shopping_enabled']) ? '1' : '0');
        Setting::put('whatsapp_number', preg_replace('/\D/', '', (string) ($data['whatsapp_number'] ?? '')));
        Setting::put('whatsapp_message', $data['whatsapp_message'] ?? '');

        Notification::make()
            ->success()
            ->title('Ayarlar kaydedildi')
            ->send();
    }
}
