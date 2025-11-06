<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('followup_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('follow_up_id');
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('status_id');
            $table->text('notes')->nullable();
            $table->dateTime('contacted_at');
            $table->timestamps();

            $table->foreign('follow_up_id')
                ->references('id')->on('follow_ups')
                ->onDelete('cascade');
            $table->foreign('staff_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
            $table->foreign('type_id')
                ->references('id')->on('followup_types')
                ->onDelete('cascade');
            $table->foreign('status_id')
                ->references('id')->on('followup_statuses')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('followup_histories');
    }
};
