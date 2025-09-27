<?php

namespace Database\Seeders;

use App\Http\Controllers\UserController;
use App\Http\Requests\UserRequest;
use App\Models\Agent;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'name' => 'Agent Probridge',
            'email' => 'aprobridge@gmail.com',
            'password' => Hash::make('P@ssword1234'),
            'primary_contact' => '2567792736833',
            'user_types' => 'Agent',
        ];

        DB::beginTransaction();
        $user = User::firstOrCreate(['email' => $data['email']], $data);

        $data = [
            'national_id' => '1218096789',
            'user_id' => $user->id
        ];

        Agent::firstOrCreate(['user_id' => $user->id], $data);
        $user->givePermissionTo([
            "update agent",
            "update user",
            "create agent gallery"
        ]);
        
        DB::commit();

        if (Agent::count() < 2) {
            Agent::factory()->create();
        }
    }
}
