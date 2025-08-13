<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Activity;
use App\Models\Service;

class BaseDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categories
        Category::insert([
            ['name' => 'Individual'],
            ['name' => 'Company'],
        ]);

        // Activities
        Activity::insert([
            ['name' => 'IT Services'],
            ['name' => 'E-commerce'],
            ['name' => 'Blogging'],
        ]);

        // Services
        Service::insert([
            ['service' => 'Hosting', 'renew_type' => 'annual'],
            ['service' => 'Hosting', 'renew_type' => 'mensual'],
            ['service' => 'DomainName', 'renew_type' => 'annual'],
        ]);
    }
}
