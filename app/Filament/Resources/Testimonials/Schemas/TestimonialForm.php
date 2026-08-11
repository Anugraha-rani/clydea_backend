<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

use Filament\Schemas\Components\Section;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')
                    ->schema([

                        TextInput::make('client_name')->label('Client Name')->required()->maxLength(255),

                        TextInput::make('company')->label('Company')->maxLength(255),

                        TextInput::make('designation')->label('Designation')->maxLength(255),

                        Select::make('rating')->label('Rating')->options([
                                1 => '1 Star',
                                2 => '2 Stars',
                                3 => '3 Stars',
                                4 => '4 Stars',
                                5 => '5 Stars',
                            ])
                            ->default(5)
                            ->required(),

                    ])->columns(2),

                Section::make('Review')->schema([

                        Textarea::make('review')->label('Review')->required()->rows(6)->columnSpanFull(),

                    ]),

                Section::make('Client Image')->schema([

                        FileUpload::make('client_image')->label('Client Image')->image()->disk('public')->directory('testimonials')->imageEditor()->maxSize(2048),

                    ]),

                
            ]);
    }
}
