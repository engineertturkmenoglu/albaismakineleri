<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kategori Bilgileri')
                    ->columns(2)
                    ->schema([
                        Select::make('parent_id')
                            ->label('Üst Kategori')
                            ->placeholder('— Ana Kategori —')
                            ->options(fn () => Category::query()
                                ->orderBy('name')
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->helperText('Boş bırakırsanız ana (kök) kategori olur.'),
                        TextInput::make('name')
                            ->label('Kategori Adı')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->label('URL (slug)')
                            ->unique(ignoreRecord: true)
                            ->helperText('Boş bırakılırsa otomatik oluşturulur.'),
                        TextInput::make('sort_order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0),
                        FileUpload::make('image')
                            ->label('Görsel')
                            ->image()
                            ->disk('public')
                            ->directory('categories')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                        Textarea::make('description')
                            ->label('Açıklama')
                            ->columnSpanFull()
                            ->rows(2),
                    ]),
            ]);
    }
}
