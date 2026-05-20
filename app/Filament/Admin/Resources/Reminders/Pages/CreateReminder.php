<?php

namespace App\Filament\Admin\Resources\Reminders\Pages;

use App\Filament\Admin\Resources\Reminders\ReminderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReminder extends CreateRecord
{
    protected static string $resource = ReminderResource::class;
}
