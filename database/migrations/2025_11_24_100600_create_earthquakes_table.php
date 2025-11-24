<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
        Schema::create('earthquakes', function (Blueprint $table) {
        $table->id();
        $table->float('mag')->nullable();
        $table->string('place')->nullable();
        $table->bigInteger('quake_time')->nullable();
        $table->text('url')->nullable();
        $table->double('latitude')->nullable();
        $table->double('longitude')->nullable();
        $table->double('depth')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('earthquakes');
    }
};
