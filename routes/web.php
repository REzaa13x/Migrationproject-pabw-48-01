<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CampaignController;

Route::get('/', function () {
    return redirect('/admin/campaigns'); // langsung redirect ke kampanye
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('campaigns', CampaignController::class);
});
