<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class DepartmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Department Info')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Name'),
                        TextEntry::make('employees_count')
                            ->state(function ($record): int {
                                return $record->employees()->count();
                            })
                            ->label('Number of Employees'),
                    ])->columns(2),
            ]);
    }
}
