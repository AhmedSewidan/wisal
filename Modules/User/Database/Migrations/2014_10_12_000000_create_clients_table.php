<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration {

	public function up()
	{
		Schema::create('clients', function(Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->string('phone_code');
			$table->string('phone');
			$table->string('email')->nullable();
			$table->string('password')->nullable();
            $table->boolean('status')->default(0);
            $table->boolean('is_verified')->default(0);
			$table->softDeletes();
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('clients');
	}
}