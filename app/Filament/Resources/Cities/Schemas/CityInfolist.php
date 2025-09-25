<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class CityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('City Info')
                    ->schema([
                        TextEntry::make('state.name')
                            ->label('State Name'),
                        TextEntry::make('name')
                            ->label('City Name'),
                    ])->columns(2),
            ]);
    }


}
