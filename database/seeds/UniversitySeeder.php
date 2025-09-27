<?php

namespace Database\Seeders;

use App\Models\University;
use App\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'name' => 'University Probridge',
            'email' => 'uprobridge@gmail.com',
            'password' => Hash::make('P@ssword1234'),
            'primary_contact' => '256770883733',
            'user_types' => 'University',
            'motto' => fake()->word
        ];

        DB::beginTransaction();
        $user = User::firstOrCreate(['email' => $data['email']], $data);

        $data = [
            'user_id' => $user->id
        ];

        University::firstOrCreate(['user_id' => $user->id], $data);
        $user->givePermissionTo([
            "update university",
            "update user",
            "create university gallery",
            "update university gallery"
        ]);
        
        DB::commit();

        if (University::count() < 2) {
            // create additional if less than 2
            University::factory()->create();
        }
    }
}
