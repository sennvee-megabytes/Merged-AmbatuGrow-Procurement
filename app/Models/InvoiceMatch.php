<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'purchase_order_id',
        'delivery_receipt_id',
        'invoice_id',
        'supplier_invoice_id',
        'matched_by',
        'match_status',
        'po_total',
        'receipt_total',
        'invoice_total',
        'variance_amount',
        'matched_at',
        'notes',
    ];

    protected $casts = [
        'po_total' => 'decimal:2',
        'receipt_total' => 'decimal:2',
        'invoice_total' => 'decimal:2',
        'variance_amount' => 'decimal:2',
        'matched_at' => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function deliveryReceipt()
    {
        return $this->belongsTo(DeliveryReceipt::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function supplierInvoice()
    {
        return $this->belongsTo(SupplierInvoice::class);
    }

    public function matcher()
    {
        return $this->belongsTo(User::class, 'matched_by');
    }
}