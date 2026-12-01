<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('category');
            $table->string('listing_type')->default('sale');

            $table->text('description');
            $table->string('location');
            $table->decimal('price', 15, 2);
            $table->string('contact_number', 20);

            $table->string('property_image')->nullable();
            $table->date('listing_date');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();

            $table->index(['category', 'price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
