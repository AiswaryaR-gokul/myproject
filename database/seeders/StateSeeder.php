<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\State;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $india = Country::where('name', 'India')->first();

        // List of Indian states to insert
        $states = ['Maharashtra', 'Karnataka', 'Tamil Nadu', 'Delhi'];

        // Loop through states and create if not exists
        foreach ($states as $state) {
            State::firstOrCreate([
                'name' => $state,
                'country_id' => $india->id,
            ]);
        }
    }
}
