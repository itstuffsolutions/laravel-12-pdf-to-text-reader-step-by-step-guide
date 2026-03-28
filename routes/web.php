<?php
  
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFReaderController;

Route::get('/upload-pdf', [PDFReaderController::class, 'index'])->name('upload.pdf');
Route::post('/read-pdf', [PDFReaderController::class, 'readPDF'])->name('read.pdf');