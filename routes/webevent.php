
<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

// 7 route CRUD Event, hanya bisa dibuka setelah login
Route::resource('events', EventController::class)
    ->middleware('ceklogin');
