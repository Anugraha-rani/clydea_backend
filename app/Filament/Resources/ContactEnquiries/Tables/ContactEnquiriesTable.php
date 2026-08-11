<?php

namespace App\Filament\Resources\ContactEnquiries\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;

class ContactEnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Name')->searchable()->sortable(),

                TextColumn::make('email')->label('Email')->searchable(),

                TextColumn::make('phone')->label('Phone'),

                TextColumn::make('subject')->label('Subject')->limit(40),

                IconColumn::make('is_read')->label('Read')->boolean(),

                IconColumn::make('is_replied')->label('Replied')->boolean(),

                TextColumn::make('created_at')->label('Received')->dateTime()->sortable(),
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