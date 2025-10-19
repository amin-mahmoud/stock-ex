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

            $table->timestamp('user_confirmed_at')->after('updated_at')->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {

            $table->timestamp('order_received_at')->after('user_confirmed_at')->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {

            $table->timestamp('order_on_way_at')->after('order_received_at')->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {

            $table->timestamp('order_delivered_at')->after('order_on_way_at')->nullable();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('user_confirmed_at');
            $table->dropColumn('order_received_at');
            $table->dropColumn('order_on_way_at');
            $table->dropColumn('order_delivered_at');
        });
    }
};
