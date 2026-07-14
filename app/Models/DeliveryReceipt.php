<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryReceipt extends Model
{
    use HasFactory;

    protected $fillable = ['dr_number','purchase_order_id','received_at','location','items'];

    protected $casts = [
        'items' => 'array',
        'received_at' => 'datetime',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function receiptItems()
    {
        return $this->hasMany(DeliveryReceiptItem::class);
    }

    public function invoiceMatches()
    {
        return $this->hasMany(InvoiceMatch::class);
    }
}
