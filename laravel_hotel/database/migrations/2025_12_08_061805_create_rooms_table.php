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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_type');
            $table->decimal('price',8,2); // 8 total (6 sebelum,
            // 2 selepas . 100000.00
            //$table->integer('hotel_id'); 
            // onDelete('cascade') -> when hotel is deleted, room will be deleted as well
            // null -> when hotel is deleted, id for room = null
            // onDelete('no action') -> when hotel is deleted, the rooms linked  will remain as it is
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
