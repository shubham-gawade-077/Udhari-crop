<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFollowupsTable extends Migration
{
    public function up()
    {
        Schema::create('payment_followups', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('invoice_id');
            $table->date('followup_date');
            $table->integer('status');
            $table->text('remark')->nullable();
            $table->date('next_followup_date')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('followups');
    }
}
