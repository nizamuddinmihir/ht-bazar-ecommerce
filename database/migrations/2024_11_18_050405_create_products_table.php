<?php

use App\Enums\CountryWiseVisiblity;
use App\Enums\Visiblity;
use App\Enums\ProductType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('permalink')->nullable();

            $table->string('image')->nullable(); // Main image
            $table->json('gallery')->nullable(); // Multiple images

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('sub_category_id')->nullable()->constrained('sub_categories')->cascadeOnDelete();

            $table->integer('quantity')->default(200);
            $table->longText('description')->nullable();
            $table->unsignedInteger('selling_price')->nullable();
            $table->unsignedInteger('discount_price')->nullable();
            $table->unsignedInteger('position')->nullable();
            $table->boolean('status')->default(true);

            // SEO
            $table->string('meta_title')->nullable();
            $table->string('meta_tags')->nullable();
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
        Schema::dropIfExists('products');
    }
};
