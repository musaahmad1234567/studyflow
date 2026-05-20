<?php

namespace App\Filament\Admin\Resources\Tasks\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')
                    ->label('Task Title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('subject')
                    ->label('Subject')
                    ->required(),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(4),

                DatePicker::make('deadline')
                    ->required(),

                Select::make('priority')
                    ->options([

                        'low' => 'Low',

                        'medium' => 'Medium',

                        'high' => 'High',

                    ])
                    ->required(),

                Select::make('status')
                    ->options([

                        'pending' => 'Pending',

                        'progress' => 'Progress',

                        'completed' => 'Completed',

                    ])
                    ->default('pending')
                    ->required(),

                FileUpload::make('file')
                    ->directory('tasks')
                    ->nullable(),

            ]);
    }
}