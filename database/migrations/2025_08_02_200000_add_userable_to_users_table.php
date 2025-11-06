<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('userable_id')->nullable()->after('id');
            $table->string('userable_type')->nullable()->after('userable_id');
            $table->index(['userable_id', 'userable_type']);
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['userable_id', 'userable_type']);
            $table->dropColumn(['userable_id', 'userable_type']);
        });
    }
};
