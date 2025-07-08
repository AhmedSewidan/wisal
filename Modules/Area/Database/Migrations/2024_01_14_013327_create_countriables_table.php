<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Modules\Area\Entities\Country;

return new class  extends Migration {

	public function up()
	{
		Schema::create('countriables', function(Blueprint $table) {
			$table->id();

			$table->string('countriable_type');
			$table->integer('countriable_id');

			$table->foreignIdFor(Country::class);

			$table->foreign('country_id')->references('id')->on('countries');

			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('countriables');
	}
};
