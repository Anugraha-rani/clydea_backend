<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Service Information')
                    ->description('Basic information about the service')
                    ->schema([

                        TextInput::make('title')
                            ->label('Service Title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', \Illuminate\Support\Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->rows(4)
                            ->columnSpanFull(),

                        RichEditor::make('description')
                        ->label('Service Description')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),
                     Section::make('Service Banner')
                    ->schema([

                        FileUpload::make('banner_image')
                            ->label('Banner Image')
                            ->image()
                            ->disk('public')
                            ->directory('services')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->columnSpanFull(),

                    ]),
                    Section::make('Status')
                    ->schema([

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                           

                    ]),



            ]);
    }
}
