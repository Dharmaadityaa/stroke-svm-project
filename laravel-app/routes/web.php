<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrediksiController;

Route::get('/', function () {
    return redirect('/prediksi');
});

Route::get('/prediksi', [PrediksiController::class, 'index'])->name('prediksi.index');

Route::post('/prediksi', [PrediksiController::class, 'predict'])->name('prediksi.predict');

Route::get('/dataset', [PrediksiController::class, 'dataset'])->name('dataset.index');

Route::post('/dataset/upload', [PrediksiController::class, 'uploadDataset'])->name('dataset.upload');