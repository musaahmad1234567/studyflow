<?php

namespace App\Filament\Admin\Resources\Tasks\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject')
                    ->badge()
                    ->searchable(),

                TextColumn::make('priority')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {

                        'low' => 'success',

                        'medium' => 'warning',

                        'high' => 'danger',

                    }),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {

                        'pending' => 'danger',

                        'progress' => 'warning',

                        'completed' => 'success',

                    }),

                TextColumn::make('deadline')
                    ->date()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->since(),

            ]);
    }
}