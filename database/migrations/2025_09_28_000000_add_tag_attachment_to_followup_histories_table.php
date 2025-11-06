<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTagAttachmentToFollowupHistoriesTable extends Migration
{
    public function up()
    {
        Schema::table('followup_histories', function (Blueprint $table) {
            $table->string('tag')->nullable()->after('lead_id');
            $table->string('attachment')->nullable()->after('tag');
        });
    }

    public function down()
    {
        Schema::table('followup_histories', function (Blueprint $table) {
            $table->dropColumn(['tag', 'attachment']);
        });
    }
}
