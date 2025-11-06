<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('status_id');
            $table->text('notes')->nullable();
            $table->date('last_contact_date')->nullable();
            $table->date('next_followup_date')->nullable();
            $table->timestamps();

            $table->foreign('staff_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
            $table->foreign('lead_id')
                ->references('id')->on('leads')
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
        Schema::dropIfExists('follow_ups');
    }
};
