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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('icon')->nullable()->comment('FontAwesome or any icon class');
            $table->string('slug');
            $table->foreignId('image_id')->nullable()->constrained('uploads')->nullOnDelete();
            $table->unsignedInteger('position')->nullable();
            $table->boolean('status')->default(false);

            // SEO Section:
            $table->string('meta_title')->nullable();
            $table->string('meta_tags')->comment('keywords')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
