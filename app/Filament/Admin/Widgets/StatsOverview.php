<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Task;
use App\Models\Schedule;
use App\Models\Reminder;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Total Tasks', Task::count())
                ->color('primary'),

            Stat::make(
                'Pending',
                Task::where('status', 'pending')->count()
            )
                ->color('danger'),

            Stat::make(
                'Completed',
                Task::where('status', 'done')->count()
            )
                ->color('success'),

            Stat::make(
                'Schedules',
                Schedule::count()
            )
                ->color('warning'),

            Stat::make(
                'Reminders',
                Reminder::count()
            )
                ->color('info'),

        ];
    }
}