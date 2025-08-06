<?php

use Illuminate\Support\Facades\Route;
use Modules\InvitationService\Http\Controllers\InvitationServiceController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('invitationservices', InvitationServiceController::class)->names('invitationservice');
});
