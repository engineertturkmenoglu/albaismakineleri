<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Banner')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Başlık')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('subtitle')
                            ->label('Alt Başlık')
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Görsel (önerilen 1600×600)')
                            ->image()
                            ->disk('public')
                            ->directory('banners')
                            ->imageEditor()
                            ->columnSpanFull(),
                        TextInput::make('link_url')
                            ->label('Bağlantı (URL)')
                            ->placeholder('/kategori/hidrolik-sistem'),
                        TextInput::make('button_text')
                            ->label('Buton Metni')
                            ->placeholder('İncele'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }
}
