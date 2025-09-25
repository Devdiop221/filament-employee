<?php
namespace App\Filament\Resources\States\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

use Filament\Schemas\Components\Section;

class StatesInfolist
{
    public static function configure(Schema $schema): Schema
    {
         return $schema
            ->components([
                Section::make('State Info')
                    ->schema([
                        TextEntry::make('country.name')
                            ->label('Country Name'),
                        TextEntry::make('name')
                            ->label('State Name'),
                    ])->columns(2),
            ]);
    }


}
