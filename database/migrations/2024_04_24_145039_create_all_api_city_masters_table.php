<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllApiCityMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('all_api_city_masters', function (Blueprint $table) {
            $table->id();
            $table->string('origin')->nullable();
            $table->string('city_name')->nullable();
            $table->string('city_code')->nullable();
            $table->string('state')->nullable();
            $table->string('country_name')->nullable();
            $table->string('country_code')->nullable();
            $table->string('locality')->nullable();
            $table->string('region')->nullable();
            $table->string('subregion')->nullable();
            $table->string('location_name')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('all_api_city_masters');
    }
}
