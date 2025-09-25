<?php

namespace App\Filament\App\Resources\Employees\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;


class EmployeeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Relationships')
                    ->schema([
                        TextEntry::make('country.name')
                            ->label('Country'),
                        TextEntry::make('city.name')
                            ->label('City'),
                        TextEntry::make('state.name')
                            ->label('State'),
                        TextEntry::make('department.name')
                            ->label('Department'),
                    ])->columns(2),
                Section::make('Name')
                    ->schema([
                        TextEntry::make('first_name')
                            ->label('First Name'),
                        TextEntry::make('middle_name')
                            ->label('Middle Name'),
                        TextEntry::make('last_name')
                            ->label('Last Name'),

                    ])->columns(3),
                Section::make('Address')
                    ->schema([
                        TextEntry::make('address')
                            ->label('Address'),
                        TextEntry::make('zip_code')
                            ->label('Zip Code'),
                    ])->columns(2),

            ]);
    }
}
