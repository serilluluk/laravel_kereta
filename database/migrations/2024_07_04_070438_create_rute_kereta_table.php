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
        Schema::create('rute_kereta', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kereta_id');
            $table->unsignedBigInteger('stasiun_id');
            $table->datetime('waktu_keberangkatan'); 
            $table->datetime('waktu_kedatangan');
            $table->timestamps();
        });
    }
        
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rute_kereta');
    }
};
