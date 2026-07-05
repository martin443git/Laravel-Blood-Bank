<?php

namespace Database\Seeders;

use App\Models\BloodBag;
use App\Models\BloodBank;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@medico.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $bloodBank = BloodBank::create([
            'name' => 'Central Blood Bank',
            'location' => 'Nairobi',
            'contact_person' => 'Jane Doe',
            'contact_number' => '0712345678',
            'status' => 'active',
        ]);

        $bloodBank->users()->attach($admin->id);

        $refrigerator = Refrigerator::create([
            'blood_bank_id' => $bloodBank->id,
            'name' => 'Fridge A',
            'location' => 'Cold Room 1',
            'temperature_range_min' => 2.0,
            'temperature_range_max' => 6.0,
            'status' => 'healthy',
        ]);

        BloodBag::create([
            'refrigerator_id' => $refrigerator->id,
            'bag_number' => 'BAG-001',
            'blood_group' => 'O+',
            'donor_name' => 'John Doe',
            'collection_date' => now()->subDays(5)->toDateString(),
            'expiry_date' => now()->addDays(1)->toDateString(),
            'quantity_ml' => 450,
            'status' => 'available',
        ]);

        BloodBag::create([
            'refrigerator_id' => $refrigerator->id,
            'bag_number' => 'BAG-002',
            'blood_group' => 'A-',
            'donor_name' => 'Alice Kim',
            'collection_date' => now()->subDays(10)->toDateString(),
            'expiry_date' => now()->subDays(1)->toDateString(),
            'quantity_ml' => 350,
            'status' => 'expired',
        ]);

        TemperatureLog::create([
            'refrigerator_id' => $refrigerator->id,
            'temperature' => 5.4,
            'recorded_at' => now(),
            'status' => 'safe',
        ]);

        TemperatureLog::create([
            'refrigerator_id' => $refrigerator->id,
            'temperature' => 9.2,
            'recorded_at' => now()->subMinute(),
            'status' => 'critical',
        ]);
    }
}
