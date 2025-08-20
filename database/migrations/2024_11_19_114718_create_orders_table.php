<?php

use App\Enums\SalesBy;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('order_code')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('address');
            $table->string('city');
            $table->string('postal_code')->nullable();
            $table->enum('payment_method', array_column(PaymentMethod::cases(), 'value'))->nullable();
            $table->text('order_notes')->nullable();
            $table->string('bkash_number')->nullable();
            $table->string('rocket_number')->nullable();
            $table->string('transaction_id')->nullable();
            $table->enum('status', array_column(OrderStatus::cases(), 'value'))->default(OrderStatus::Processing->value);
            $table->enum('sales_by', array_column(SalesBy::cases(), 'value'))->default(SalesBy::Customer->value);
            $table->string('order_ip')->nullable();
            $table->timestamp('ordered_at')->nullable();
            $table->decimal('total_price', 16, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
