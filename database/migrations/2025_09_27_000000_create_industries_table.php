<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndustriesTable extends Migration
{
    public function up()
    {
        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('parent_id')->nullable()->default(null);
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('industries')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('industries');
    }
}
