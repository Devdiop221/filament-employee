<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Team;
use App\Models\Employee;
use App\Models\User;

class StatsAdminOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
        Stat::make('Users', User::query()->count())
            ->description('All users from the database')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->chart([7, 2, 10, 3, 15, 4, 17])
            ->color('success'),
        Stat::make('Teams', Team::query()->count())
            ->description('All teams from the database')
            ->descriptionIcon('heroicon-m-arrow-trending-down')
            ->color('danger'),
        Stat::make('Employees', Employee::query()->count())
            ->description('All employees from the database')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->color('success'),

        ];
    }
}
