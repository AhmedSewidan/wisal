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
        Schema::dropIfExists('tokens');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('tokens', function (Blueprint $table) {
			$table->increments('id');
			$table->string('token', 225)->nullable();
			$table->string('tokenable_type');
			$table->integer('tokenable_id');
			$table->timestamps();
        });
    }
};
