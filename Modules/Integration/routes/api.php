<?php

use Illuminate\Support\Facades\Route;
use Modules\Integration\Http\Controllers\AiApiController;

Route::post('/v1/ai/chat', [AiApiController::class, 'chat']);
