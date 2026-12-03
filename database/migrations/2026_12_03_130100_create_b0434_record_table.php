<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0434_record', function (Blueprint $table) {
            $table->id();
            $table->string('property_code');
            $table->string('address_line');
            $table->date('available_on')->nullable();
            $table->boolean('keys_ready')->default(false);
            $table->text('listing_note')->nullable();
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0434_record');
    }
};
