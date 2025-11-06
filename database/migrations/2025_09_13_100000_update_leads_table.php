<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->json('mobile')->nullable()->change();
            $table->string('referred_by', 150)->nullable()->after('source_id');
            $table->unsignedBigInteger('created_by_id')->nullable()->after('referred_by');
            $table->longText('notes')->nullable()->after('created_by_id');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('mobile', 20)->nullable()->change();
            $table->dropColumn(['referred_by', 'created_by_id', 'notes']);
        });
    }
};
