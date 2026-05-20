<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Task;
use App\Models\Schedule;
use App\Models\Reminder;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Total Tasks', Task::count())
                ->description('All tasks data')
                ->color('warning'),

            Stat::make('Schedules', Schedule::count())
                ->description('Study schedules')
                ->color('success'),

            Stat::make('Reminders', Reminder::count())
                ->description('Reminder notifications')
                ->color('danger'),

            Stat::make(
                'Completed',
                Task::where('status', 'done')->count()
            )
                ->description('Finished tasks')
                ->color('primary'),

        ];
    }
}