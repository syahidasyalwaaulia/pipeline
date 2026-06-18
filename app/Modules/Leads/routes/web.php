<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('leads/pipeline', [LeadController::class, 'pipeline'])->name('leads.pipeline');
    Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export');
    Route::post('leads/import', [LeadController::class, 'import'])->name('leads.import');
    Route::get('pipeline/export', [LeadController::class, 'exportPipeline'])->name('pipeline.export');
    Route::post('pipeline/import', [LeadController::class, 'importPipeline'])->name('pipeline.import');
    Route::patch('leads/{lead}/stage', [LeadController::class, 'updateStage'])->name('leads.stage');
    Route::post('leads/{lead}/activities', [LeadController::class, 'storeActivity'])->name('leads.activities.store');
    Route::resource('leads', LeadController::class);
});
