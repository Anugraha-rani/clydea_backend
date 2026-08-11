<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('client_image')->label('Photo')->disk('public')->circular(),

                TextColumn::make('client_name')->label('Client')->searchable()->sortable(),

                TextColumn::make('company')->label('Company')->searchable(),

                TextColumn::make('designation')->label('Designation'),

                TextColumn::make('rating')->label('Rating')->formatStateUsing(
                        fn ($state) => str_repeat('★', (int) $state)
                    ),
            ])

            ->recordActions([EditAction::make(),DeleteAction::make(),])

            ->toolbarActions([DeleteBulkAction::make(),])->paginated(false);
    }
}