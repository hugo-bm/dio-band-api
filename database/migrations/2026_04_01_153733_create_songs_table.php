<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('songs', function (Blueprint $table) {
    $table->id();
    $table->string('title', 150);
    $table->string('album', 60)->nullable();
    $table->string('gender', 50);
    $table->integer('track_number');
    $table->date('release_date');
    $table->bigInteger('duration');
    $table->string('lyrics')->nullable();
    $table->unsignedBigInteger('popularity')->default(0);

    $table->foreignId('band_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->timestamps();

    $table->index(['band_id', 'title']); 
    $table->index('release_date');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('songs');
    }
};
