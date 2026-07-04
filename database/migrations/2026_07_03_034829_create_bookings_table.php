<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {

            $table->increments('id');

            $table->string('booking_code',30)->unique();

            $table->unsignedInteger('user_id');

            $table->unsignedInteger('service_id');

            $table->date('booking_date');

            $table->time('booking_time');

            $table->string('customer_name',100);

            $table->string('customer_phone',20);

            $table->text('customer_address');

            $table->text('notes')->nullable();
            
            $table->text('admin_notes')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->enum('status',[
                'Pending',
                'Diproses',
                'Teknisi Berangkat',
                'Selesai',
                'Dibatalkan'
            ])->default('Pending');

            $table->timestamps();

            $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();

            $table->foreign('service_id')
                    ->references('id')
                    ->on('services')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};