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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->after('email')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('location')->after('phone')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('vat_number')->after('location')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('cr_number')->after('vat_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn('cr_number');
            $table->dropColumn('vat_number');
            $table->dropColumn('location');
        });
    }
};
