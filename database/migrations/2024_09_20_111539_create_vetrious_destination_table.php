<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVetriousDestinationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vetrious_destination', function (Blueprint $table) {
            $table->id();
            $table->string('HotelID');
            $table->string('Name');
            $table->string('CountryID');
            $table->string('DestinationID');
            $table->string('ZoneID');
            $table->string('CategoryID');
            $table->string('Address');
            $table->string('ZipCode');
            $table->string('City');
            $table->string('Phone');
            $table->string('Fax');
            $table->string('Email');
            $table->string('URLWeb');
            $table->string('Latitude');
            $table->string('Longitude');
            $table->string('Roulette');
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
        Schema::dropIfExists('vetrious_destination');
    }
}
