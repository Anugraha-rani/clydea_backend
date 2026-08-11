<?php

namespace App\Filament\Resources\AboutUs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;


class AboutUsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Company Information')
                    ->description('Basic information about the company')
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Company Name')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label('Company Description')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Mission & Vision')
                    ->schema([
                        Textarea::make('mission')
                            ->label('Mission')
                            ->rows(5),

                        Textarea::make('vision')
                            ->label('Vision')
                            ->rows(5),
                    ])
                    ->columns(2),

                Section::make('Company Statistics')
                    ->description('Statistics displayed on the About Us section')
                    ->schema([
                        TextInput::make('statistics.years_experience')
                            ->label('Years Experience')
                            ->placeholder('10+'),

                        TextInput::make('statistics.projects_completed')
                            ->label('Projects Completed')
                            ->placeholder('250+'),

                        TextInput::make('statistics.happy_clients')
                            ->label('Happy Clients')
                            ->placeholder('150+'),

                        TextInput::make('statistics.team_members')
                            ->label('Team Members')
                            ->placeholder('20+'),
                    ])
                    ->columns(2),

                Section::make('About Image')
                    ->schema([
                        FileUpload::make('about_image')
                            ->label('About Image')
                            ->image()
                            ->disk('public')
                            ->directory('about')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),

            ]);
    }
}

