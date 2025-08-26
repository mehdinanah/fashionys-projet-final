<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // الزبون لي دار الطلب
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            // تفاصيل الطلب
            $table->json('items'); // قائمة المنتجات بصيغة JSON (id, title, qty, price...)

            // المجموع الكلي
            $table->decimal('total', 10, 2);

            // حالة الدفع
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');

            // حالة الطلب (تحديثها لاحقاً من لوحة الإدارة مثلاً)
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');

            // Stripe
            $table->string('stripe_session')->nullable();
            $table->string('stripe_payment_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};
