<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // when migration is created
    public function up(): void
    {
        // hotels - nama table
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // name - VARCHAR
            $table->string('location'); // location - VARCHAR
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    // rollback - cancel migration
    public function down(): void
    {
        Schema::dropIfExists('hotels');
        
    }
};
