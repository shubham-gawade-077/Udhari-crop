<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id('id');
            $table->string('invoice_number');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('client_id');
            $table->date('invoice_date');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('received_amount', 15, 2)->default(0);
            $table->decimal('balance_due', 15, 2)->default(0);
            $table->enum('payment_status', [
                'DONE', 'PENDING', 'PARTIAL', 'STATEMENT SENT', 'NOT ANSWERED'
            ])->default('PENDING');
            $table->text('remarks')->nullable();
            $table->timestamps();

            // Add foreign key if customers table exists
            // $table->foreign('customer_id')->references('id')->on('customers');
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
}
