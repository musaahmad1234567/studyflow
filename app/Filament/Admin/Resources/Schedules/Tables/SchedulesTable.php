<?php

namespace App\Filament\Admin\Resources\Schedules\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('day'),

                TextColumn::make('subject'),

                TextColumn::make('start_time'),

                TextColumn::make('end_time'),

                TextColumn::make('teacher'),

            ]);
    }
}