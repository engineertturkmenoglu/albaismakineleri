<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Sipariş No')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('customer_name')
                    ->label('Müşteri')
                    ->description(fn (Order $record) => $record->customer_phone)
                    ->searchable(['customer_name', 'customer_email', 'customer_phone']),
                TextColumn::make('items_count')
                    ->label('Kalem')
                    ->counts('items')
                    ->badge(),
                TextColumn::make('total')
                    ->label('Tutar')
                    ->money('TRY')
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label('Ödeme')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::PAYMENT_STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'pending' => 'warning',
                        'confirmed', 'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Sipariş Durumu')
                    ->options(Order::STATUSES),
                SelectFilter::make('payment_status')
                    ->label('Ödeme Durumu')
                    ->options(Order::PAYMENT_STATUSES),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('markPaid')
                    ->label('Ödendi İşaretle')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Ödemeyi onayla')
                    ->modalDescription('Bu siparişin ödemesini "Ödendi" olarak işaretlemek istediğinize emin misiniz?')
                    ->modalSubmitActionLabel('Evet, ödendi')
                    ->visible(fn (Order $record) => $record->payment_status !== 'paid')
                    ->action(fn (Order $record) => $record->markAsPaid()),
                EditAction::make()->label('Görüntüle / Düzenle'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}
