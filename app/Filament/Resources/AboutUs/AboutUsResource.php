<?php

namespace App\Filament\Resources\AboutUs;

use App\Filament\Resources\AboutUs\Pages\CreateAboutUs;
use App\Filament\Resources\AboutUs\Pages\EditAboutUs;
use App\Filament\Resources\AboutUs\Pages\ListAboutUs;
use App\Filament\Resources\AboutUs\Schemas\AboutUsForm;
use App\Filament\Resources\AboutUs\Tables\AboutUsTable;
use App\Models\About;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AboutUsResource extends Resource
{
    protected static ?string $model = About::class;
    protected static ?string $navigationLabel = 'About Us';

protected static ?string $modelLabel = 'About Us';

protected static ?string $pluralModelLabel = 'About Us';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'About Us';

    public static function form(Schema $schema): Schema
    {
        return AboutUsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AboutUsTable::configure($table)->paginated(false);

    }

    public static function getRelations(): array
    {
        return [
            
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAboutUs::route('/'),
            'create' => CreateAboutUs::route('/create'),
            'edit' => EditAboutUs::route('/{record}/edit'),
        ];
    }
}
