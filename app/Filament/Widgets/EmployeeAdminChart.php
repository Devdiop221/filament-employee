<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Employee;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;


class EmployeeAdminChart extends ChartWidget
{
    protected ?string $heading = 'Employee Admin Chart';

    public static ?int $sort = 3;

    protected string $color = 'info';

    protected function getData(): array
    {
          $data = Trend::model(Employee::class)
        ->between(
            start: now()->startOfMonth(),
            end: now()->endOfMonth(),
        )
        ->perDay()
        ->count();

    return [
        'datasets' => [
            [
                'label' => 'Employees',
                'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
            ],
        ],
        'labels' => $data->map(fn (TrendValue $value) => $value->date),
    ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
