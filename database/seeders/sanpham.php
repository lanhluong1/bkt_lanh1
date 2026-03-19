<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class sanpham extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sanpham')->insert([
            ['TenSP' => 'SamSung','SoLuong' => '14','GiaSP' => '13000000'],
            ['TenSP' => 'Redmi_12','SoLuong' => '7','GiaSP' => '6000000'],
            ['TenSP' => 'redmi_12_pro','SoLuong' => '14','GiaSP' => '9000000']
            ]);
    }
}
