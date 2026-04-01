<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transports', function (Blueprint $table) {
            $table->id('transport_id');
            $table->unsignedBigInteger('trip_id');
            $table->string('type');
            $table->string('pricing_type');
            $table->integer('price');
            $table->timestamps();
            
            $table->foreign('trip_id')
                ->references('trip_id')
                ->on('trips')
                ->onDelete('cascade');
        });
    }
    public function down(): void { Schema::dropIfExists('transports'); }
};