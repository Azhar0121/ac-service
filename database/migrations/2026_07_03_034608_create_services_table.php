<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name',100);
            $table->string('slug',150)->unique();
            $table->string('image');
            $table->text('short_description');
            $table->longText('description');
            $table->decimal('starting_price',10,2);
            $table->boolean('is_active')->default(true);
            $table->string('icon')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};