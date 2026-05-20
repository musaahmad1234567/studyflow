<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Task;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return view('welcome');

});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MAIN PAGES
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        return view('dashboard');

    })->name('dashboard');

    Route::get('/tasks', function () {

        return view('tasks');

    })->name('tasks');

    Route::get('/schedules', function () {

        return view('schedules');

    })->name('schedules');

    Route::get('/reminders', function () {

        return view('reminders');

    })->name('reminders');

    /*
    |--------------------------------------------------------------------------
    | UPDATE TASK STATUS
    |--------------------------------------------------------------------------
    */

    Route::patch('/tasks/{task}/status', function (
        Request $request,
        Task $task
    ) {

        $task->update([

            'status' => $request->status

        ]);

        return back();

    })->name('tasks.status');

});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';