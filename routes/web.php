<?php

use App\Http\Controllers\WorkJobController;
use Illuminate\Support\Facades\Route;

Route::get('', fn() => to_route('jobs.index'));
Route::resource('jobs', WorkJobController::class)->only(['index', 'show']);
