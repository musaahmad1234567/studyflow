<?php

namespace App\Filament\Admin\Resources\Reminders\Schemas;

// use App\Models\Task;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;

class ReminderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('task_id')
                    ->relationship('task', 'title')
                    ->required(),

                DateTimePicker::make('reminder_date')
                    ->required(),

                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'done' => 'Done',
                    ])
                    ->default('active')
                    ->required(),


            ]);
    }
}