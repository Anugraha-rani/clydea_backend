<?php

namespace App\Filament\Resources\ContactEnquiries\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class ContactEnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Information')->schema([

                        TextInput::make('name')->label('Name')->required(),

                        TextInput::make('email')->label('Email')->email()->required(),

                        TextInput::make('phone')->label('Phone')->tel(),

                        TextInput::make('subject')->label('Subject'),])->columns(2),

                Section::make('Message')->schema([

                        Textarea::make('message')->label('Customer Message')->rows(8)->disabled()->columnSpanFull(),]),

                Section::make('Reply')->schema([

                        Textarea::make('reply')->label('Reply')->rows(6)->columnSpanFull(),

                        Toggle::make('is_read')->label('Read')->default(false),

                        Toggle::make('is_replied')->label('Replied')->default(false),])->columns(2),

            
            ]);
    }
}
