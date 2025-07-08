<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\User\Entities\Client;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Client::withTrashed()->update(['deleted_at' => null]);

        $clientsWithoutProfile = Client::whereDoesntHave('profile')->get();

        foreach ($clientsWithoutProfile as $client) {
            $client->allIgnores()->delete();
            $client->requests()->delete();
            $client->clearMediaCollection();
            
            $client->forceDelete();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
