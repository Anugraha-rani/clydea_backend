<?php

namespace App\Filament\Resources\Portfolios\RelationManagers;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\CreateAction;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                FileUpload::make('image')->label('Portfolio Image')->image()->disk('public')->directory('portfolio-images')->imageEditor()->maxSize(2048)->required(),

                TextInput::make('caption')->label('Image Caption')->maxLength(255),

                TextInput::make('display_order')->label('Display Order')->numeric()->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('image')->label('Image')->disk('public')->square()->size(80),

                TextColumn::make('caption')->label('Caption'),

                TextColumn::make('display_order')->label('Order')->sortable(),

            ])

            ->headerActions([
    CreateAction::make(),
])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}