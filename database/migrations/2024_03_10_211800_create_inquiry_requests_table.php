<?php

use App\Models\InquiryRequest;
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
        Schema::create('inquiry_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('status')->default(InquiryRequest::PENDING);
            $table->string('inquiry_reason');
            $table->longText('inquiry_reason_text')->nullable();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('offers_count');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('orders', function (Blueprint $table) {

            $table->integer('offers_count')->after('status')->default(0);
        });
        Schema::dropIfExists('inquiry_requests');
    }
};
