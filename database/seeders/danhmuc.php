<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class danhmuc extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('danhmuc')->insert([
            ['NoiDung' => 'dòng điện thoại có rất nhiều tính năng'],
            ]);
    }
}
