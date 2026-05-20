<?php

namespace App\Filament\Admin\Resources\Reminders\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RemindersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('task.title')
                    ->label('Task'),

                TextColumn::make('reminder_date')
                    ->dateTime(),

                TextColumn::make('status')
                    ->badge(),

            ]);
    }
}