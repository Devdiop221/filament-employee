<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;

class CountryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Country Info')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Name'),
                        TextEntry::make('code')
                            ->label('Code'),
                        TextEntry::make('phonecode')
                            ->label('Phone Code'),
                    ])->columns(2),
            ]);
    }
}
