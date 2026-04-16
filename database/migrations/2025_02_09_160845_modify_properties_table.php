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
        Schema::table('properties', function (Blueprint $table) {

            $table->dropColumn('state');
            $table->dropColumn('country');
            $table->dropColumn('city');

            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('city_id');
            $table->unsignedBigInteger('area_id');
            $table->text('pinned_map');
            $table->unsignedBigInteger('agency_id');
            $table->foreign('area_id')->references('id')->on('areas')->onDelete('cascade');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('cascade');
            $table->foreign('agency_id')->references('id')->on('agencies')->onDelete('cascade');
            DB::statement("ALTER TABLE properties MODIFY COLUMN status ENUM('pending', 'approved', 'disapproved', 'completed', 'disabled') NOT NULL DEFAULT 'pending'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {

            $table->string('country');
            $table->string('state');
            $table->string('city');
                  $table->dropColumn('area_id');
                  DB::statement("ALTER TABLE properties MODIFY COLUMN status ENUM('pending', 'approved', 'disapproved', 'completed') NOT NULL DEFAULT 'pending'");
        });
    }
};
