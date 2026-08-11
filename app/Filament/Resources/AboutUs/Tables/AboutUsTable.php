<?php

namespace App\Filament\Resources\AboutUs\Tables;

use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class AboutUsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')->label('Company Name'),

                Tables\Columns\TextColumn::make('short_description')->label('Short Description')->limit(60),

                Tables\Columns\TextColumn::make('mission')->label('Mission')->limit(50),

                Tables\Columns\TextColumn::make('vision')->label('Vision')->limit(50),

                Tables\Columns\ImageColumn::make('about_image')->label('Image'),

                
            ])

            ->actions([
                EditAction::make(),
            ])

            ->paginated(false);
    }
}