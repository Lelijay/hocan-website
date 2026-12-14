<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonationResource\Pages;
use App\Models\Donation;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Donations';

    protected static ?string $modelLabel = 'donation';

    // Pledges are financial records: the panel shows them, it does not edit them.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('amount')
                    ->money(fn (Donation $record) => $record->currency ?: 'KES')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('payment_method')
                    ->label('Method')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('frequency')
                    ->label('Giving')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'monthly' ? 'Monthly' : 'One-time')
                    ->color(fn (string $state): string => $state === 'monthly' ? 'success' : 'gray'),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->placeholder('not given'),

                TextColumn::make('provider_reference')
                    ->label('Gateway reference')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('none'),

                TextColumn::make('paid_at')
                    ->label('Paid')
                    ->dateTime('d M Y H:i')
                    ->placeholder('not paid')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Pledged')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                    ]),

                SelectFilter::make('payment_method')
                    ->label('Method')
                    ->options([
                        'mpesa' => 'M-Pesa',
                        'paystack' => 'Paystack',
                        'paypal' => 'PayPal',
                    ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonations::route('/'),
        ];
    }
}
