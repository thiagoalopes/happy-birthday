<?php

use App\Http\Controllers\Api\BirthdayCardController;
use Illuminate\Support\Facades\Route;

Route::get('/aniversarios/hoje', [BirthdayCardController::class, 'index']);
