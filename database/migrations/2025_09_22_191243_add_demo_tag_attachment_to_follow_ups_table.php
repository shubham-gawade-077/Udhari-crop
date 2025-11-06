<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->date('demo_start_date')->nullable()->after('status_id');
            $table->date('demo_end_date')->nullable()->after('demo_start_date');
            $table->string('tag')->nullable()->after('demo_end_date');
            $table->string('attachment')->nullable()->after('tag');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            //
        });
    }
};
