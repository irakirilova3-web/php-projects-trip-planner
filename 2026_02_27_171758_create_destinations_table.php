<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id('destination_id');
            $table->unsignedBigInteger('trip_id');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('country_id');
            $table->string('country_name');
            $table->string('city_name')->nullable();
            $table->string('image')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->timestamps();

            $table->foreign('trip_id')
                ->references('trip_id')
                ->on('trips')
                ->onDelete('cascade');

            // FK vers countries (clé primaire = country_id)
            $table->foreign('country_id')
                ->references('country_id')
                ->on('countries')
                ->onDelete('cascade');

        });
    }
    public function down(): void { Schema::dropIfExists('destinations'); }
};