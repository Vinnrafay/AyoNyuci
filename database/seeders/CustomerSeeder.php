<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Budi',
            'email' => 'budi@gmail.com',
            'password' => '123456',
            'role' => 'customer',
        ]);

        Customer::create([
            'user_id' => $user->id,
            'phone' => '08123456789',
            'address' => 'Jakarta',
        ]);
    }
}