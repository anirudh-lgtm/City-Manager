<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password123'),
            ]
        );

        // Seed Indian cities
        $cities = [
            ['city_name' => 'Mumbai',      'state' => 'Maharashtra',    'population' => '12,442,373'],
            ['city_name' => 'Delhi',        'state' => 'Delhi',          'population' => '11,034,555'],
            ['city_name' => 'Bengaluru',    'state' => 'Karnataka',      'population' => '8,443,675'],
            ['city_name' => 'Hyderabad',    'state' => 'Telangana',      'population' => '6,809,970'],
            ['city_name' => 'Ahmedabad',    'state' => 'Gujarat',        'population' => '5,577,940'],
            ['city_name' => 'Chennai',      'state' => 'Tamil Nadu',     'population' => '7,088,000'],
            ['city_name' => 'Kolkata',      'state' => 'West Bengal',    'population' => '4,496,694'],
            ['city_name' => 'Surat',        'state' => 'Gujarat',        'population' => '4,467,797'],
            ['city_name' => 'Pune',         'state' => 'Maharashtra',    'population' => '3,124,458'],
            ['city_name' => 'Jaipur',       'state' => 'Rajasthan',      'population' => '3,046,163'],
            ['city_name' => 'Lucknow',      'state' => 'Uttar Pradesh',  'population' => '2,817,105'],
            ['city_name' => 'Kanpur',       'state' => 'Uttar Pradesh',  'population' => '2,765,348'],
            ['city_name' => 'Nagpur',       'state' => 'Maharashtra',    'population' => '2,405,665'],
            ['city_name' => 'Indore',       'state' => 'Madhya Pradesh', 'population' => '1,960,631'],
            ['city_name' => 'Thane',        'state' => 'Maharashtra',    'population' => '1,818,872'],
            ['city_name' => 'Bhopal',       'state' => 'Madhya Pradesh', 'population' => '1,795,648'],
            ['city_name' => 'Visakhapatnam','state' => 'Andhra Pradesh', 'population' => '1,728,128'],
            ['city_name' => 'Pimpri-Chinchwad','state'=> 'Maharashtra',  'population' => '1,727,692'],
            ['city_name' => 'Patna',        'state' => 'Bihar',          'population' => '1,684,222'],
            ['city_name' => 'Vadodara',     'state' => 'Gujarat',        'population' => '1,670,806'],
        ];

        foreach ($cities as $city) {
            City::firstOrCreate(['city_name' => $city['city_name']], $city);
        }
    }
}
