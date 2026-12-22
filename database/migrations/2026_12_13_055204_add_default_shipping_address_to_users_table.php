<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('shipping_street')->nullable()->after('phone');
            $table->string('shipping_number')->nullable()->after('shipping_street');
            $table->string('shipping_complement')->nullable()->after('shipping_number');
            $table->string('shipping_district')->nullable()->after('shipping_complement');
            $table->string('shipping_city')->nullable()->after('shipping_district');
            $table->string('shipping_state', 2)->nullable()->after('shipping_city');
            $table->string('shipping_postal_code', 20)->nullable()->after('shipping_state');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_street',
                'shipping_number',
                'shipping_complement',
                'shipping_district',
                'shipping_city',
                'shipping_state',
                'shipping_postal_code',
            ]);
        });
    }
};
