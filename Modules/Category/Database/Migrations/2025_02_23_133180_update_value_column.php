<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('category_values', function (Blueprint $table) {
            $table->json('value')->change();
        });
    }

    public function down(): void
    {
        Schema::table('category_values', function (Blueprint $table) {
            $table->string('value')->change();
        });
    }
};
