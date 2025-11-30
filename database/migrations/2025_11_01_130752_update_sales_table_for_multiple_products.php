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
        Schema::table('sales', function (Blueprint $table) {
            // Add customer_id
            if (!Schema::hasColumn('sales', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }
            
            // Add freight field (total freight for the sale)
            if (!Schema::hasColumn('sales', 'freight')) {
                $table->decimal('freight', 10, 2)->default(0)->after('amount');
            }
            
            // Make product_id, quantity nullable (moved to sale_items)
            if (Schema::hasColumn('sales', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable()->change();
            }
            if (Schema::hasColumn('sales', 'quantity')) {
                $table->unsignedInteger('quantity')->nullable()->change();
            }
            
            // Keep customer_name and phone_number for backward compatibility but make nullable
            if (Schema::hasColumn('sales', 'customer_name')) {
                $table->string('customer_name')->nullable()->change();
            }
            if (Schema::hasColumn('sales', 'phone_number')) {
                $table->string('phone_number')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'customer_id')) {
                $table->dropForeign(['customer_id']);
                $table->dropColumn('customer_id');
            }
            if (Schema::hasColumn('sales', 'freight')) {
                $table->dropColumn('freight');
            }
        });
    }
};
