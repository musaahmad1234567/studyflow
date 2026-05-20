<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\TaskChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
   protected function getFooterWidgets(): array
{
    return [
        TaskChart::class,
    ];
}
}