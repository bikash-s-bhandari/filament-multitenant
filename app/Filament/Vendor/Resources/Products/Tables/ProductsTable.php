<?php

namespace App\Filament\Vendor\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->square()
                    ->defaultImageUrl(asset('images/product-placeholder.png')),
                    TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    TextColumn::make('category.name')
                    ->label('Category')
                    ->badge(),
                    TextColumn::make('price')
                    ->money('NPR')
                    ->sortable(),
                    TextColumn::make('stock')
                    ->sortable()
                    ->color(fn (int $state) => $state < 5 ? 'danger' : 'success'),
                    IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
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
