<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeadSourcesSeeder extends Seeder
{
    public function run()
    {
        DB::table('lead_sources')->insert([
            ['id' => 1, 'name' => 'Google Ads', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 2, 'name' => 'Referral', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 3, 'name' => 'Website', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 4, 'name' => 'LinkedIn', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
        ]);
    }
}
