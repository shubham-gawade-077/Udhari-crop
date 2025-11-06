<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('location')->nullable();
            $table->json('alternative_number')->nullable();
            $table->boolean('service_interest')->default(false);
            $table->string('industry')->nullable();
            $table->string('subindustry')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['location', 'alternative_number', 'service_interest', 'industry', 'subindustry']);
        });
    }
}
