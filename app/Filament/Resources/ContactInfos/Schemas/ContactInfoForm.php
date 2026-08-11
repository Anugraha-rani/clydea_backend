<?php

namespace App\Filament\Resources\ContactInfos\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class ContactInfoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Information')->schema([

                        Textarea::make('address')->label('Address')->rows(4)->columnSpanFull(),

                        TextInput::make('phone')->label('Phone')->tel(),

                        TextInput::make('email')->label('Email')->email(),

                        Textarea::make('google_map')->label('Google Map Embed / URL')->rows(4),

                        Textarea::make('working_hours')->label('Working Hours')->rows(4),

                    ])->columns(2),

            ]);
            
    }
}
