<?php

namespace App\Filament\App\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Team;
use App\Models\Employee;
use App\Models\Department;
use Filament\Facades\Filament;



class StatsAppOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
             Stat::make('Users', Team::find(Filament::getTenant())->first()->members()->count())
            ->description('All users from the database')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('success'),
        Stat::make('Departments', Department::query()->whereBelongsTo(Filament::getTenant())->count())
            ->description('All departments from the database')
            ->descriptionIcon('heroicon-m-arrow-trending-down')
            ->color('danger'),
        Stat::make('Employees', Employee::query()->whereBelongsTo(Filament::getTenant())->count())
            ->description('All employees from the database')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->color('success'),
        ];
    }
}
