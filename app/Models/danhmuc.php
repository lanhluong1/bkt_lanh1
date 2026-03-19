<?php

namespace App\Models;

use Database\Seeders\sanpham;
use Illuminate\Database\Eloquent\Model;

class danhmuc extends Model
{
    protected $table = 'danhmuc';
    protected $fillable = ['NoiDung'];
    protected $primaryKey = 'MaDM';
    
}