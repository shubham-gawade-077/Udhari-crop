<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->json('alternate_mobiles')->nullable();
            // Additional Basic Information
            $table->string('customer_type')->nullable();
            $table->string('category')->nullable();
            $table->string('primary_mobile')->nullable();
            $table->string('contact_person')->nullable();
            // Address Information
            $table->string('house_no')->nullable();
            $table->string('street')->nullable();
            $table->string('area')->nullable();
            $table->string('city')->nullable();
            $table->string('pincode')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            // GST & Compliance Details
            $table->string('gst_number')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('business_type')->nullable();
        });
    }

    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['alternate_mobiles']);
            $table->dropColumn([
                'customer_type', 'category', 'primary_mobile', 'contact_person',
                'house_no', 'street', 'area', 'city', 'pincode', 'state', 'country',
                'gst_number', 'pan_number', 'business_type'
            ]);
        });
    }
};
