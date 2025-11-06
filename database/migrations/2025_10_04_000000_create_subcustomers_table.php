<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubcustomersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('subcustomers', function (Blueprint $table) {
            $table->id();
            $table->string('address')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('alternate_mobiles')->nullable();
            $table->integer('category')->nullable();
            $table->integer('agency_id')->nullable();
            $table->string('primary_mobile');
            $table->string('contact_persons')->nullable();
            $table->string('house_no')->nullable();
            $table->string('street')->nullable();
            $table->string('area')->nullable();
            $table->string('city')->nullable();
            $table->string('pincode')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('pan_number')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('subcustomers');
    }
}
