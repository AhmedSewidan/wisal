<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStatusInClientRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('client_requests', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('client_requests', function (Blueprint $table) {
            $table->integer('status')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('client_requests', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('client_requests', function (Blueprint $table) {
            $table->enum('status', [
                'like', 'like_reply', 'ask_for_photos_access', 'accepted_photos_access',
                'ask_for_meeting', 'accepted_meeting'
            ]);
        });
    }
}