<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('source')->default('online')->after('status');
            $table->string('fulfillment')->default('shipping')->after('source');
            $table->string('payment_method')->nullable()->after('fulfillment');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('customer_type')->default('person')->after('customer_id');
            $table->string('company_name')->nullable()->after('customer_phone');
            $table->string('trade_name')->nullable()->after('company_name');
            $table->string('document', 14)->nullable()->after('trade_name');
            $table->string('customer_email')->nullable()->change();
            $table->string('shipping_street')->nullable()->change();
            $table->string('shipping_city')->nullable()->change();
            $table->string('shipping_state', 2)->nullable()->change();
            $table->string('shipping_postal_code', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropColumn([
                'source',
                'fulfillment',
                'payment_method',
                'paid_at',
                'customer_type',
                'company_name',
                'trade_name',
                'document',
            ]);
        });
    }
};
