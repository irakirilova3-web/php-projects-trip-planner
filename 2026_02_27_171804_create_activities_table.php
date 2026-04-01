<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('activities', function (Blueprint $table) {
            $table->id('activite_id');
            $table->unsignedBigInteger('destination_id');
            $table->string('title');
            $table->text('about')->nullable();
            $table->string('location')->nullable();
            $table->date('day')->nullable();
            $table->time('start_time')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->integer('price_per_person');
            $table->timestamps();

            $table->foreign('destination_id')
            ->references('destination_id')
            ->on('destinations')
            ->onDelete('cascade');
        });
    }
    public function down(): void { Schema::dropIfExists('activities'); }
};