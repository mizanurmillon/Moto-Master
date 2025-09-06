<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::insert([
            [
                'id'             => 1,
                'email'          => 'support@gmail.com',
                'system_name'    => 'Laravel',
                'logo'           => 'backend/assets/images/logo.png',
                'favicon'        => 'backend/assets/images/logo.png',
                'created_at'     => Carbon::now(),
            ],
        ]);
    }
}
