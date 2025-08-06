<?php

use Illuminate\Support\Facades\Route;
use Modules\InvitationService\Http\Controllers\InvitationServiceController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('invitationservices', InvitationServiceController::class)->names('invitationservice');
});
