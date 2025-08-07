<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('HotelName')->nullable();
            $table->string('HotelCode')->nullable();
            $table->string('Location')->nullable();
            $table->string('LocationCode')->nullable();
            $table->string('Preferred')->nullable();
            $table->string('Category')->nullable();
            $table->string('RoomType')->nullable();
            $table->string('CountryId')->nullable();
            $table->string('RoomBasis')->nullable();
            $table->string('SpecialOffer')->nullable();
            $table->string('Availability')->nullable();
            $table->string('TotalPrice')->nullable();
            $table->string('Currency')->nullable();
            $table->string('HotelSearchCode')->nullable();
            $table->string('Thumbnail')->nullable();
            $table->string('HotelImage')->nullable();
            $table->string('Remark')->nullable();
            $table->string('Rating')->nullable();
            $table->string('Description')->nullable();
            $table->string('Reviews')->nullable();
            $table->string('RoomFacilities')->nullable();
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
        Schema::dropIfExists('hotels');
    }
}
