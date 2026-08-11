<?php

namespace App\Filament\Resources\ContactInfos\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ContactInfosTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->columns([
                TextColumn::make('phone')->label('Phone'),

                TextColumn::make('email')->label('Email'),

                TextColumn::make('address')->label('Address')->limit(60),

                TextColumn::make('updated_at')->label('Last Updated')->dateTime(),
            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->paginated(false);
    }
}