<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;


class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')->schema([

                        TextInput::make('name')->label('Client Name')->required()->maxLength(255),

                        TextInput::make('website_url')->label('Website URL')->url()->maxLength(500),

                        FileUpload::make('company_logo')->label('Company Logo')->image()->disk('public')->directory('clients')->imageEditor()->maxSize(2048),])->columns(2),

                Section::make('Display Settings')->schema([

                        TextInput::make('display_order')->label('Display Order')->numeric()->default(0),]) ->columns(2),

            ]);
    }
}
