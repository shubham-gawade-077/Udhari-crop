<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCategoryVarcharOnSubcustomersTable extends Migration
{
    public function up()
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            $table->string('category', 50)->change();
        });
    }

    public function down()
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            $table->integer('category')->change();
        });
    }
}
