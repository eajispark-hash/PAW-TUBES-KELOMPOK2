<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('order_number')->constrained('users')->nullOnDelete();
            $table->string('source')->default('Web')->after('payment_method');
            $table->timestamp('sold_at')->nullable()->after('status');
        });

        DB::table('orders')->whereNull('sold_at')->update([
            'sold_at' => DB::raw('created_at'),
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['source', 'sold_at']);
        });
    }
};
