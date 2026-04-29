<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use Filament\Widgets\ChartWidget;

class StudentChart extends ChartWidget
{
    protected ?string $heading = 'Total Student';
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Total Students',
                    'data' => [Student::count()],
                    'backgroundColor' => '#36A2EB',
                ],
            ],
            'labels' => ['Students'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
