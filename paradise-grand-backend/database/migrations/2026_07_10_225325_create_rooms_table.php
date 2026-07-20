<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge')->nullable();
            $table->unsignedBigInteger('price'); // in FCFA
            $table->string('size'); // e.g. "32 sq m"
            $table->unsignedTinyInteger('capacity');
            $table->string('bed_type');
            $table->text('description');
            $table->text('long_description');
            $table->json('images'); // array of image paths
            $table->json('amenities'); // array of amenity strings
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};