<?php

namespace App\Filament\Resources\Clients\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('company_logo')->label('Logo')->disk('public'),

                TextColumn::make('name')->label('Client')->searchable()->sortable(),

                TextColumn::make('website_url')->label('Website')->url(fn ($record) => $record->website_url)->openUrlInNewTab(),

                TextColumn::make('display_order')->label('Order')->sortable(),
            ])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                DeleteBulkAction::make(),
            ])

            ->paginated(false);
    }
}