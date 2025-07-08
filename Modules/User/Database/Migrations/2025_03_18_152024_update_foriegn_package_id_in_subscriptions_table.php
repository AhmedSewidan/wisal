<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropForeign(['package_id']); // Drop existing foreign key
            $table->foreign('package_id')
                ->references('id')
                ->on('packages')
                ->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropForeign(['package_id']); // Drop new foreign key
            $table->foreign('package_id')
                ->references('id')
                ->on('packages')
                ->onDelete('RESTRICT');
        });
    }
};
