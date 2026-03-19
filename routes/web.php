<?php

use App\Http\Controllers\SanphamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [SanphamController::class, 'trangchu']); 
Route::get('/sanpham', [SanphamController::class, 'hienSanpham']); 
Route::get('/danhmuc', [SanphamController::class, 'hienDanhmuc']);
Route::get('/sanpham/delete/{id}', [SanphamController::class, 'deleteSanpham']);
Route::get('/danhmuc/delete/{id}', [SanphamController::class, 'deleteDanhMuc']);
Route::get('/sanpham/create', [SanphamController::class, 'createSanpham']);
Route::post('/sanpham/store', [SanphamController::class, 'storeSanpham']);
Route::get('/danhmuc/create', [SanphamController::class, 'createDanhMuc']);
Route::post('/danhmuc/store', [SanphamController::class, 'storeDanhMuc']);
Route::get('/sanpham/edit/{MaSP}', [SanPhamController::class, 'edit']);
Route::put('/sanpham/update/{MaSP}', [SanPhamController::class, 'update']);