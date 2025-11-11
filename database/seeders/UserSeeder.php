<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::create([
            "name" => "Admin User",
            "email" => "admin@dentalclinic.com",
            "password" => Hash::make("password"),
            "role" => "admin",
            "phone" => "+1234567890",
        ]);

        User::create([
            "name" => "Dr. John Smith",
            "email" => "doctor@dentalclinic.com",
            "password" => Hash::make("password"),
            "role" => "doctor",
            "phone" => "+1234567891",
            "specialization" => "General Dentistry",
        ]);

        User::create([
            "name" => "Receptionist",
            "email" => "reception@dentalclinic.com",
            "password" => Hash::make("password"),
            "role" => "receptionist",
            "phone" => "+1234567892",
        ]);
    }
}