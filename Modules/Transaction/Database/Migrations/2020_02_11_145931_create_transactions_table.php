<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Transaction\Entities\Transaction;
use Modules\User\Entities\Client;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('method')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('tran_id')->nullable();
            $table->string('result')->nullable();
            $table->string('post_date')->nullable();
            $table->string('ref')->nullable();
            $table->string('track_id')->nullable();
            $table->string('auth')->nullable();
            $table->float('amount')->nullable();
            $table->string('status')->default(Transaction::PENDING);

            $table->float('tax')->default(0.0);
            $table->float('tax_percentage')->default(0.0);

            $table->string('street1')->nullable();
            $table->string('state')->nullable();
            $table->string('postcode')->nullable();
            $table->longText('address')->nullable();
            $table->longText('qr_path')->nullable();

            $table->string('country')->nullable();
            $table->string('city')->nullable();
            
            $table->string('phone_code')->nullable();
            $table->string('phone')->nullable();

			$table->foreignIdFor(Client::class)->nullable();

            $table->morphs('transaction');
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
        Schema::dropIfExists('transactions');
    }
}
