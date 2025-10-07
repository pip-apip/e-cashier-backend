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
        Schema::create('layouts_tables', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            // $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('total_floor');
            $table->integer('total_table');
            $table->integer('grid_x');
            $table->integer('grid_y');
            $table->json('grid_index');
            $table->json('additional_layouts');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layouts_tables');
    }
};
