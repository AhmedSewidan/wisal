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
        Schema::create('client_request_payments', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('client_request_id')->nullable();
            $table->foreign('client_request_id')
                ->references('id')
                ->on('client_requests')
                ->onDelete('SET NULL');

            $table->float('amount');
            $table->enum('type', ['sender', 'receiver']);
            $table->enum('status', ['pending', 'success', 'failed']);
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
        Schema::dropIfExists('client_request_payments');
    }
};
