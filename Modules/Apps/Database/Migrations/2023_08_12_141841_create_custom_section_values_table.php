<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Apps\Entities\FrontSection;

class CreateCustomSectionValuesTable extends Migration
{
    
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_section_values', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->longText('values')->nullable();
            $table->bigInteger('custom_section_id');
            $table->integer('status')->default(1);
            $table->integer('order')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('custom_section_values');
    }
}
