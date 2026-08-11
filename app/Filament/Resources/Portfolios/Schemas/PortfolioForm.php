<?php

namespace App\Filament\Resources\Portfolios\Schemas;

use Filament\Schemas\Schema;

use App\Models\Category;
use App\Models\Service;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Illuminate\Support\Str;

class PortfolioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Section::make('Project Information')
                    ->schema([

                        TextInput::make('title')
                            ->label('Project Title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Select::make('category_id')
    ->label('Category')
    ->options(
        Category::query()
            
            ->pluck('name', 'id')
    )
    ->searchable()
    ->preload()
    ->required(),

                        Select::make('service_id')
                            ->label('Service')
                            ->options(
                                Service::query()
                                    ->where('is_active', true)
                                    ->orderBy('title')
                                    ->pluck('title', 'id')
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('client_name')
                            ->label('Client Name')
                            ->maxLength(255),

                        DatePicker::make('completed_date')
                            ->label('Completed Date'),

                        TextInput::make('project_url')
                            ->label('Project URL')
                            ->url()
                            ->maxLength(500),

                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->rows(4)
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label('Project Description')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

                Section::make('Cover Image')
                    ->schema([

                        FileUpload::make('cover_image')
                            ->label('Cover Image')
                            ->image()
                            ->disk('public')
                            ->directory('portfolios')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->required(),

                    ]),

                Section::make('Project Status')
                    ->schema([

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                    ])
                    ->columns(2),

            ]);
    }
}
