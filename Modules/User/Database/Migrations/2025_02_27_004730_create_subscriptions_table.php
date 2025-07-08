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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id('id');
            
            $table->enum('status', ['pending', 'active','expired','canceled'])->default('pending');

            $table->integer('likes_count')->default(0);
            $table->integer('max_likes_number')->default(0);
            $table->boolean('is_unlimited')->default(false);

            $table->date('expire_at')->nullable();
            $table->json('billing_data')->nullable();
            
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('package_id');

            $table->foreign('client_id')->references('id')->on('clients');
            $table->foreign('package_id')->references('id')->on('clients');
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
        Schema::dropIfExists('subscriptions');
    }
};
