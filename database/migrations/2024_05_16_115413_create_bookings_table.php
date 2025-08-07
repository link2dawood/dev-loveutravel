<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('GoBookingCode')->nullable();
            $table->string('GoReference')->nullable();
            $table->string('ClientBookingCode')->nullable();
            $table->string('BookingStatus')->nullable();
            $table->string('TotalPrice')->nullable();
            $table->string('Currency')->nullable();
            $table->string('HotelSearchCode')->nullable();
            $table->string('ArrivalDate')->nullable();
            $table->string('CancellationDeadline')->nullable();
            $table->string('Nights')->nullable();
            $table->string('NoAlternativeHotel')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('hotel_id')->nullable();
            $table->string('rooms')->nullable();
            $table->string('roomtype')->nullable();
            $table->string('intent_id')->nullable();
            $table->string('client_secret')->nullable();
            $table->string('amount')->nullable();
            $table->string('payment_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bookings');
    }
}
