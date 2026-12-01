<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Kategori')
                    ->description(fn ($record) => $record->parent?->name ? '↳ '.$record->parent->name : 'Ana Kategori')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parent.name')
                    ->label('Üst Kategori')
                    ->placeholder('Ana Kategori')
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                TextColumn::make('products_count')
                    ->label('Ürün')
                    ->counts('products')
                    ->badge(),
                TextColumn::make('children_count')
                    ->label('Alt Kategori')
                    ->counts('children')
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Sıra')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('parent_id')
                    ->label('Üst Kategori')
                    ->relationship('parent', 'name'),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
