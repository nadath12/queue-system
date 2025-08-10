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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('menu_name');
            $table->string('icon')->nullable();
            $table->string('menu_link')->nullable();
            $table->string('menu_deskripsi')->nullable();
            $table->string('controller')->nullable();
            $table->string('function')->nullable();
            $table->string('input_type')->nullable();
            $table->integer('level')->default(0);
            $table->integer('menu_top_id')->default(0);
            $table->enum('is_active',['0','1'])->default('1');
            $table->integer('urut')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
