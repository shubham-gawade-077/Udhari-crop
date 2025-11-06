<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterContactNumbersLongtextOnSubcustomersTable extends Migration
{
    public function up()
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            $table->longText('contact_numbers')->change();
            $table->longText('contact_persons')->change();
        });
    }

    public function down()
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            $table->text('contact_numbers')->change();
        });
    }
}
