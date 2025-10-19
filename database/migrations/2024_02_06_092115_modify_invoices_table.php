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

        Schema::table('invoices', function (Blueprint $table) {

            $table->unsignedBigInteger('address_id')->after('status')->default(0);
        });

        Schema::table('invoices', function (Blueprint $table) {

            $table->unsignedBigInteger('transaction_id')->after('address_id')->nullable();
        });

        Schema::table('invoices', function (Blueprint $table)
        {
            $table->unsignedBigInteger('shipment_id')->after('transaction_id')->nullable();
        });

        Schema::table('invoices', function (Blueprint $table) {

            $table->decimal('vat',20,2)->after('shipment_id')->default(0);
        });

        Schema::table('invoices', function (Blueprint $table) {

            $table->decimal('shipment_fees',20,2)->after('vat')->default(0);
        });

        Schema::table('invoices', function (Blueprint $table) {

            $table->decimal('total',20,2)->after('shipment_fees')->default(0);
        });

        Schema::table('invoices', function (Blueprint $table) {

            $table->boolean('is_paid')->after('total')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table)
        {
            $table->dropColumn('vat');
            $table->dropColumn('address_id');
            $table->dropColumn('total');
            $table->dropColumn('transaction_id');
            $table->dropColumn('shipment_id');
            $table->dropColumn('shipment_fees');
            $table->dropColumn('is_paid');

        });
    }
};
