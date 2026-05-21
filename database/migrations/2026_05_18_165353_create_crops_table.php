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
       Schema::create('crops', function (Blueprint $table) {

    $table->id();

    $table->foreignId('user_id')
        ->constrained()
        ->onDelete('cascade');

    $table->string('crop_name');

    $table->string('field_name')
        ->nullable();

    $table->date('sowing_date');

    $table->date('expected_harvest_date')
        ->nullable();

    $table->string('growth_stage')
        ->nullable();

    $table->string('crop_image')
        ->nullable();

    $table->text('notes')
        ->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
