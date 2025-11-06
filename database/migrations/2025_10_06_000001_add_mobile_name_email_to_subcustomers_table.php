<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMobileNameEmailToSubcustomersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            $table->string('mobile')->nullable();
            $table->string('name')->nullable()->after('id');
            $table->string('email')->nullable()->after('mobile');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            $table->dropColumn(['mobile', 'name', 'email']);
        });
    }
}
