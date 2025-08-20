<?php

use App\Enums\CustomerInquiryStatus;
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
        Schema::create('customer_inquiries', function (Blueprint $table) {
            $table->id();

            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 191);
            $table->string('phone_number', 20)->nullable()->comment('whatsapp number');
            $table->text('message');
            $table->enum('status', array_column(CustomerInquiryStatus::cases(), 'value'))->default(CustomerInquiryStatus::New->value);
            $table->string('ip_address', 45)->nullable()->comment('of senders');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_inquiries');
    }
};
