<?php

namespace App\Http\Controllers;

use App\Models\danhmuc;
use App\Models\sanpham;
use Illuminate\Http\Request;

class SanphamController extends Controller{

   public function trangchu()
    {
        return view('menu'); 
    }
       public function hienSanpham()
    {
        $sanpham = sanpham::all();
        return view('menu', compact('sanpham'));
    }
    public function hienDanhmuc()
    {
        $danhmuc = danhmuc::all();
        return view('menu', compact('danhmuc'));
    }
    public function deleteSanpham($id)
    {
        $sp = sanpham::findOrFail($id);
        $sp->delete();
        return redirect('/sanpham');
    }
    public function deleteDanhMuc($id)
    {
        $dm = danhmuc::findOrFail($id);
        $dm->delete();
        return redirect('/danhmuc');
    }
    public function createSanpham()
    {
         return view('menu', ['them' => true]);
    }
    public function storeSanpham(Request $request)
    {
        sanpham::create([
            'TenSP' => $request->TenSP,
            'SoLuong' => $request->SoLuong,
            'GiaSP' => $request->GiaSP,
        ]);
        return redirect('/sanpham'); 
    }
    public function createDanhMuc()
    {
         return view('menu', ['themDM' => true]);
    }
    public function storeDanhMuc(Request $request)
    {
        danhmuc::create([
            'NoiDung' => $request->NoiDung,
        ]);
        return redirect('/danhmuc'); 
    }
    public function edit()
    {
    return view('menu')->with('sua', true);
    }

    public function update(Request $request)
    {
        sanpham::update([
            'TenSP' => $request->TenSP,
            'SoLuong' => $request->SoLuong,
            'GiaSP' => $request->GiaSP,
        ]);
        return redirect('/sanpham');
    }
}