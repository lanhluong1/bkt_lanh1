<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sanpham extends Model
{
    protected $table = 'sanpham';
    protected $primaryKey = 'MaSP'; 
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'TenSP',
        'SoLuong',
        'GiaSP'
    ];
}