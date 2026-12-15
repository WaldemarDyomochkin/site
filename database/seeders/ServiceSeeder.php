<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Service::create([
            'name' => 'Укладка плитки на пол',
            'description' => 'Комплексная укладка керамической плитки на пол с выравниванием основания',
            'price' => 2500.00,
            'is_active' => true,
        ]);

        \App\Models\Service::create([
            'name' => 'Укладка плитки на стены',
            'description' => 'Облицовка стен плиткой с подготовкой поверхности и затиркой швов',
            'price' => 2200.00,
            'is_active' => true,
        ]);

        \App\Models\Service::create([
            'name' => 'Затирка и герметизация швов',
            'description' => 'Заполнение и обработка швов между плитками, включая влагостойкую герметизацию',
            'price' => 600.00,
            'is_active' => true,
        ]);
    }
}
