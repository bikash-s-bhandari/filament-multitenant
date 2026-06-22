<?php

namespace App\Filament\Admin\Resources\Vendors\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Vendor info')->schema([
                    TextInput::make('business_name')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('business_email')
                        ->email()
                        ->required()
                        ->maxLength(255),
                    TextInput::make('phone')
                        ->tel()
                        ->maxLength(20),
                    Textarea::make('address')
                        ->rows(2)
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),
                Section::make('Status')->schema([
                    Select::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->required(),
                    Textarea::make('rejection_reason')
                    ->rows(2)
                    ->visible(fn (Get $get) => $get('status') === 'rejected')
                    ->columnSpanFull(),

                ])->columns(2)
            ]);
    }
}
