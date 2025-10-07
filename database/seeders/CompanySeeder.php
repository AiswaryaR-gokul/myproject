<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Country;
use App\Models\State;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $india = Country::where('name', 'India')->first();

        // Get Maharashtra state record
        $maharashtra = State::where('name', 'Maharashtra')->first();

        // Create a company if not exists
        Company::firstOrCreate([
            'company_name' => 'Hexcent Pvt Ltd',
            'code' => 'HPL',
            'address' => '123 Business Street, Mumbai',
            'gst_number' => '27AAAPL5678K1Z2',
            'mobile_number' => '9876543210',
            'landline_number' => '02212345678',
            'zip' => '400001',
            'email' => 'info@hexcent.com',
            'website' => 'www.hexcent.com',
            'country_id' => $india->id,
            'state_id' => $maharashtra->id
        ]);
    }
}
