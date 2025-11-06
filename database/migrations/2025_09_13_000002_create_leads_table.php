<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 150);
            $table->string('email', 150)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('company', 150)->nullable();
            $table->unsignedBigInteger('source_id');
            $table->timestamps();

            $table->foreign('source_id')
                ->references('id')->on('lead_sources')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
