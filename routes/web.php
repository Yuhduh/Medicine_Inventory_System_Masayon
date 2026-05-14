<?php

use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use App\Models\medicine;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/export', function () {
    $filter = request('filter', '');
    $medicines = $filter 
        ? medicine::where('status', $filter)->get() 
        : medicine::all();
    return view('medicine-export', compact('medicines', 'filter'));
})->middleware(['auth', 'verified'])->name('export');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('medicine', MedicineController::class);
    
    Route::get('/medicine-export', function () {
    $filter = request('filter', '');
    if ($filter) {
            $medicines = medicine::where('status', $filter)->get();
        } else {
            $medicines = medicine::all();
        }
    return (new FastExcel($medicines))->download('medicine.xlsx');
    })->name('medicine.export');
}); 
require __DIR__.'/auth.php';
