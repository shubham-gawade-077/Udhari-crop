<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->unsignedBigInteger('lead_id')->nullable()->change();
            $table->unsignedBigInteger('type_id')->nullable()->change();
            $table->unsignedBigInteger('status_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            $table->unsignedBigInteger('lead_id')->nullable(false)->change();
            $table->unsignedBigInteger('type_id')->nullable(false)->change();
            $table->unsignedBigInteger('status_id')->nullable(false)->change();
        });
    }
};
