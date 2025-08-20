<?php

use App\Enums\WidgetType;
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
        Schema::create('widgets', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();                                // Optional title for the widget
            $table->enum('type', array_column(WidgetType::cases(), 'value'));   // E.g. 'text', 'image', 'slider', 'video', etc.
            $table->integer('position')->default(0);                               // Position/order in a section
            $table->boolean('status')->default(true);                           // Show/hide widget
            $table->json('settings')->nullable();                               // JSON to store widget-specific settings
            $table->json('data')->nullable();                                   // JSON to store widget content/data
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('widgets');
    }
};
