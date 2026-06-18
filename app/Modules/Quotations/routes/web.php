<?php

use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');
    Route::post('quotations/{quotation}/send', [QuotationController::class, 'send'])->name('quotations.send');
    Route::post('quotations/{quotation}/accept', [QuotationController::class, 'accept'])->name('quotations.accept');
    Route::post('quotations/{quotation}/reject', [QuotationController::class, 'reject'])->name('quotations.reject');
    Route::post('quotations/{quotation}/approve', [QuotationController::class, 'approve'])->name('quotations.approve');
    Route::post('quotations/{quotation}/items', [QuotationController::class, 'storeItem'])->name('quotations.items.store');
    Route::get('quotations/{quotation}/items/{item}/edit', [QuotationController::class, 'editItem'])->name('quotations.items.edit');
    Route::put('quotations/{quotation}/items/{item}', [QuotationController::class, 'updateItem'])->name('quotations.items.update');
    Route::delete('quotations/{quotation}/items/{item}', [QuotationController::class, 'destroyItem'])->name('quotations.items.destroy');
    Route::resource('quotations', QuotationController::class);
});
