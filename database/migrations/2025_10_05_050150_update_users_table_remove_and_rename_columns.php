<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subcustomers', function (Blueprint $table) {
            // Remove columns if they exist
            if (Schema::hasColumn('subcustomers', 'address')) {
                $table->dropColumn('address');
            }

            if (Schema::hasColumn('subcustomers', 'profile_picture')) {
                $table->dropColumn('profile_picture');
            }

            if (Schema::hasColumn('subcustomers', 'alternate_mobiles')) {
                $table->dropColumn('alternate_mobiles');
            }

            // Rename primary_mobile → contact_numbers
            if (Schema::hasColumn('subcustomers', 'primary_mobile')) {
                $table->renameColumn('primary_mobile', 'contact_numbers');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
