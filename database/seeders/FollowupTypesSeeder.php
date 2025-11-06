<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FollowupTypesSeeder extends Seeder
{
    public function run()
    {
        DB::table('followup_types')->insert([
            ['id' => 1, 'name' => 'Call', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 2, 'name' => 'Email', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 3, 'name' => 'Meeting', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
            ['id' => 4, 'name' => 'WhatsApp', 'created_at' => Carbon::parse('2025-09-13'), 'updated_at' => Carbon::parse('2025-09-13')],
        ]);
    }
}
