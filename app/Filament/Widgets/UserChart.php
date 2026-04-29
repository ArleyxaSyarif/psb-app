<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class UserChart extends ChartWidget
{
    protected ?string $heading = 'Total User';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Total Users',
                    'data' => [User::count()],
                    'backgroundColor' => '#FF6384',
                ],
            ],
            'labels' => ['Users'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
