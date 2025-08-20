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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->foreignId('file_id')->nullable()->constrained('uploads')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('reviews_categories')->onDelete('cascade');
            $table->unsignedInteger('position')->nullable();
            $table->string('rating')->nullable();
            $table->string('remarks')->nullable();
            $table->string('user')->nullable();
            $table->string('link')->nullable();
            $table->date('date')->nullable();
            $table->text('review')->nullable();
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
