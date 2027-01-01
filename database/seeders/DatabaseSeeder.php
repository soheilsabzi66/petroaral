<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@petroaral.ir'],
            [
                'name' => 'مدیر سیستم',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $products = [
            ['slug'=>'piping-valves','title_fa'=>'لوله و شیرآلات','title_en'=>'Piping & Valves','image'=>'piping-valves.jpg','order'=>1],
            ['slug'=>'pumps-compressors','title_fa'=>'پمپ و کمپرسور','title_en'=>'Pumps & Compressors','image'=>'pumps-compressors.jpg','order'=>2],
            ['slug'=>'heat-exchangers','title_fa'=>'مبدل‌های حرارتی','title_en'=>'Heat Exchangers','image'=>'heat-exchangers.jpg','order'=>3],
            ['slug'=>'pressure-vessels','title_fa'=>'مخازن تحت فشار','title_en'=>'Pressure Vessels & Tanks','image'=>'pressure-vessels.jpg','order'=>4],
            ['slug'=>'instrumentation','title_fa'=>'ابزار دقیق و کنترل','title_en'=>'Instrumentation & Process Control','image'=>'instrumentation.jpg','order'=>5],
            ['slug'=>'safety-equipment','title_fa'=>'تجهیزات ایمنی','title_en'=>'Safety Equipment','image'=>'safety-equipment.jpg','order'=>6],
            ['slug'=>'electrical-automation','title_fa'=>'برق و اتوماسیون','title_en'=>'Electrical & Automation','image'=>'electrical-automation.jpg','order'=>7],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(['slug' => $p['slug']], $p + ['is_active' => true]);
        }
    }
}