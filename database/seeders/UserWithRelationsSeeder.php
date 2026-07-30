<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Device;
use App\Models\ContactGroup;
use App\Models\Contact;
use App\Models\Campaign;
use Illuminate\Database\Seeder;

class UserWithRelationsSeeder extends Seeder
{
    public function run(): void
    {
        // 1 user utama untuk testing manual (kredensial jelas, gampang dipakai login)
        $user = User::factory()->create([
            'name' => 'Zul Tester',
            'email' => 'zul@test.com',
            'password' => bcrypt('password'),
        ]);

        $user->wallet()->create([
            'balance' => 100000,
        ]);

        $devices = Device::factory(2)->create(['user_id' => $user->id]);

        $group = ContactGroup::factory()->create(['user_id' => $user->id]);

        $contacts = Contact::factory(10)->create([
            'user_id' => $user->id,
            'contact_group_id' => $group->id,
        ]);

        Campaign::factory()->create([
            'user_id' => $user->id,
            'device_id' => $devices->first()->id,
        ]);
    }
}
