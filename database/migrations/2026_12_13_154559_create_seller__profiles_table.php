<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seller__profiles', function (Blueprint $table) {
            $table->id();
            $table->string("phone", 11);
            $table->string("address");
            $table->foreignId('user_id');
            $table->enum("status", ["review", "accepted"])->default("review");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller__profiles');
    }
};
