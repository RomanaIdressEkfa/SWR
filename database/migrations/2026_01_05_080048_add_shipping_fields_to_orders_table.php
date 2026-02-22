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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_cost', 8, 2)->default(0)->after('total_amount');
            $table->string('shipping_location')->nullable()->after('shipping_cost');
            $table->integer('delivery_days')->default(3)->after('shipping_location');
            $table->string('customer_email')->after('customer_name');
            $table->string('customer_city')->after('customer_address');
            $table->string('customer_postal_code')->after('customer_city');
            $table->text('notes')->nullable()->after('customer_postal_code');
            $table->enum('order_type', ['regular', 'pre-order'])->default('regular')->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_cost',
                'shipping_location',
                'delivery_days',
                'customer_email',
                'customer_city',
                'customer_postal_code',
                'notes',
                'order_type'
            ]);
        });
    }
};
