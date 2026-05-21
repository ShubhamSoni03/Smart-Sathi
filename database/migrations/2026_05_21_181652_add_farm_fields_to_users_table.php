<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'land_size')) {
                $table->string('land_size')->nullable();
            }

            if (!Schema::hasColumn('users', 'crop_type')) {
                $table->string('crop_type')->nullable();
            }

            if (!Schema::hasColumn('users', 'budget')) {
                $table->string('budget')->nullable();
            }

            if (!Schema::hasColumn('users', 'location')) {
                $table->string('location')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'land_size',
                'crop_type',
                'budget',
                'location'
            ]);
        });
    }
};