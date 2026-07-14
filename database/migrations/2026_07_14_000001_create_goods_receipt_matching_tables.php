<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('invoice_matches');
        Schema::dropIfExists('delivery_receipt_items');

        Schema::create('delivery_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_receipt_id')->constrained('delivery_receipts')->cascadeOnDelete();
            $table->foreignId('purchase_order_item_id')->nullable()->constrained('purchase_order_items')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('sku')->nullable();
            $table->string('name');
            $table->decimal('quantity_received', 10, 2)->default(0);
            $table->decimal('quantity_accepted', 10, 2)->default(0);
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->decimal('line_total', 14, 2)->default(0);
            $table->string('condition_status')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['delivery_receipt_id', 'purchase_order_item_id'], 'dri_lookup_idx');
        });

        Schema::create('invoice_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('delivery_receipt_id')->nullable()->constrained('delivery_receipts')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->foreignId('supplier_invoice_id')->nullable()->constrained('supplier_invoices')->nullOnDelete();
            $table->foreignId('matched_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('match_status')->default('pending');
            $table->decimal('po_total', 14, 2)->default(0);
            $table->decimal('receipt_total', 14, 2)->default(0);
            $table->decimal('invoice_total', 14, 2)->default(0);
            $table->decimal('variance_amount', 14, 2)->default(0);
            $table->timestamp('matched_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['supplier_id', 'purchase_order_id', 'match_status'], 'invoice_match_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_matches');
        Schema::dropIfExists('delivery_receipt_items');
    }
};