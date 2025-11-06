<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FollowupStatusesSeeder extends Seeder
{
    public function run()
    {
        DB::table('followup_statuses')->insert([
            ['id' => 1, 'name' => 'New', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 2, 'name' => 'Interested', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 3, 'name' => 'Not Interested', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 4, 'name' => 'Converted', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 5, 'name' => 'Closed', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
        ]);
    }
}
