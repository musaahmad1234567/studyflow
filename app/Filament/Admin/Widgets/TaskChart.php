<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Task;
use Filament\Widgets\ChartWidget;

class TaskChart extends ChartWidget
{
    protected ?string $heading = 'Task Statistics';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Tasks',

                    'data' => [
                        Task::where('status', 'pending')->count(),
                        Task::where('status', 'process')->count(),
                        Task::where('status', 'done')->count(),
                    ],
                ],
            ],

            'labels' => [
                'Pending',
                'Process',
                'Done',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}