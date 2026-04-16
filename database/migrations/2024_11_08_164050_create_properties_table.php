<?php

use App\Enums\PropertyStatus;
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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('arabic_title');
            $table->text('short_description')->nullable();
            $table->text('arabic_short_description')->nullable();
            $table->text('description');
            $table->text('arabic_description');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('property_location');
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->integer('floors');
            $table->integer('area');
            $table->decimal('price', 10, 2);
            $table->string('currency');
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->boolean('is_featured')->default(0);
            $table->unsignedBigInteger('category_id');
            $table->enum('type', ['Rent', 'Sell']);
            $table->enum('status', [PropertyStatus::PENDING->value, PropertyStatus::APPROVED->value, PropertyStatus::DISAPPROVED->value, PropertyStatus::COMPLETED->value, PropertyStatus::DISABLED->value])->default(PropertyStatus::PENDING->value);
            $table->timestamps();

            $table->foreign('agent_id')->references('id')->on('agents')->onDelete('set null');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
