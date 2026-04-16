<?php

use App\Enums\AgencyStatus;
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
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id")->nullable();
            $table->string('agency_name')->nullable();
            $table->string('contact_person_first_name')->nullable();
            $table->string('contact_person_last_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('email')->unique();
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('number_of_listing')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->longText('address')->nullable();
            $table->enum('status', array_column(AgencyStatus::cases(), 'value'))->default(AgencyStatus::PENDING->value);
            $table->unsignedBigInteger("plan_id")->nullable();
            $table->enum('plan_type', ['standard', 'custom'])->nullable()->comment('standard for predefined plans, custom for agency needs');
            $table->dateTime('plan_started_at')->nullable();
            $table->dateTime('plan_expired_at')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
