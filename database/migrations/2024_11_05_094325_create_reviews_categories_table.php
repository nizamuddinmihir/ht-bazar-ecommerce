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
        Schema::create('reviews_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->unsignedInteger('position')->nullable();
            
            $table->foreignId('icon_image_id')->nullable()->constrained('uploads')->nullOnDelete();
            $table->string('rating')->nullable();
            $table->string('total_reviews')->nullable();
            $table->string('remarks')->nullable();

            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews_categories');
    }
};
