<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

	public function up()
	{
		Schema::create('tokens', function(Blueprint $table) {
			$table->id('id');
			$table->string('token')->nullable();
			$table->enum('os', ['android', 'ios', 'site']);
			$table->unsignedBigInteger('client_id');
			$table->foreign('client_id')
				->references('id')->on('clients')
				->onDelete('cascade');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('tokens');
	}
};