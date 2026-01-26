<?php

use App\Http\Controllers\EmailPreviewController;
use Illuminate\Support\Facades\Route;

// Elimina la línea que no tenía corchetes. Solo deja esta:
Route::post('/v1/email/send', [EmailPreviewController::class, 'send']);
