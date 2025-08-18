<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Auth;

Auth::routes(['register' => true]); 

Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('invoices.index');
    });

    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::resource('invoices', InvoiceController::class)->except('index');

    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPDF'])->name('invoices.pdf');
});

Route::get('/home', function () {
    return redirect()->route('invoices.index');
});


Route::post('/upload', [InvoiceController::class, 'upload'])->name('invoices.upload');