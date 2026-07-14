<?php

namespace App\Http\Controllers;

use App\Models\DeliveryReceipt;
use App\Models\DeliveryReceiptItem;
use App\Models\Invoice;
use App\Models\InvoiceMatch;
use App\Models\PurchaseOrder;
use App\Models\SupplierInvoice;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MatchingController extends Controller
{
    private function getMockData()
    {
        return [
            [
                'po_number' => 'PO-2024-00041',
                'po_date' => '14 Jun 2024',
                'supplier' => 'Savanna Grain Co.',
                'commodity' => 'White Maize',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Harare Central Depot',
                'grn_number' => 'GRN-2024-03201',
                'grn_date' => '18 Jun 2024',
                'invoice_number' => 'INV-SG-8821',
                'invoice_date' => '19 Jun 2024',
                'po_amount' => 204500.00,
                'invoice_amount' => 204500.00,
                'variance' => 0.0,
                'status' => 'Matched', // Green
                'supplier_initials' => 'SG',
            ],
            [
                'po_number' => 'PO-2024-00058',
                'po_date' => '15 Jun 2024',
                'supplier' => 'Highveld Agri Traders',
                'commodity' => 'Soybeans',
                'payment_terms' => 'Net 45',
                'warehouse' => 'Bulawayo Grain Silo',
                'grn_number' => 'GRN-2024-03304',
                'grn_date' => '20 Jun 2024',
                'invoice_number' => 'INV-HA-4412',
                'invoice_date' => '21 Jun 2024',
                'po_amount' => 520000.00,
                'invoice_amount' => 520000.00,
                'variance' => -52000.00,
                'status' => 'Partial Match', // Orange
                'supplier_initials' => 'HA',
            ],
            [
                'po_number' => 'PO-2024-00072',
                'po_date' => '17 Jun 2024',
                'supplier' => 'Delta Farm Supplies',
                'commodity' => 'Wheat',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Harare Central Depot',
                'grn_number' => 'GRN-2024-03318',
                'grn_date' => '22 Jun 2024',
                'invoice_number' => null,
                'invoice_date' => null,
                'po_amount' => 153750.00,
                'invoice_amount' => 0.0,
                'variance' => 0.0,
                'status' => 'Pending Invoice', // Purple
                'supplier_initials' => 'DF',
            ],
            [
                'po_number' => 'PO-2024-00033', // Note PO-2024-00033 is shared or duplicated for different suppliers in the images
                'po_date' => '18 Jun 2024',
                'supplier' => 'Zambezi Valley Farms',
                'commodity' => 'Cotton Seed',
                'payment_terms' => 'Net 15',
                'warehouse' => 'Gweru Depot',
                'grn_number' => null,
                'grn_date' => null,
                'invoice_number' => 'INV-ZV-1109',
                'invoice_date' => '23 Jun 2024',
                'po_amount' => 347200.00,
                'invoice_amount' => 347200.00,
                'variance' => 0.0,
                'status' => 'Pending Receipt', // Purple
                'supplier_initials' => 'ZV',
            ],
            [
                'po_number' => 'PO-2024-00081',
                'po_date' => '19 Jun 2024',
                'supplier' => 'Pioneer Seeds Ltd.',
                'commodity' => 'Sunflower',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Mutare Logistics Hub',
                'grn_number' => 'GRN-2024-03337',
                'grn_date' => '24 Jun 2024',
                'invoice_number' => 'INV-PS-7734',
                'invoice_date' => '24 Jun 2024',
                'po_amount' => 412000.00,
                'invoice_amount' => 432500.00,
                'variance' => 20500.00,
                'status' => 'Mismatch', // Red
                'supplier_initials' => 'PS',
            ],
            [
                'po_number' => 'PO-2024-00002',
                'po_date' => '20 Jun 2024',
                'supplier' => 'Savanna Grain Co.',
                'commodity' => 'Yellow Maize',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Harare Central Depot',
                'grn_number' => 'GRN-2024-03261',
                'grn_date' => '25 Jun 2024',
                'invoice_number' => 'INV-SG-8839',
                'invoice_date' => '25 Jun 2024',
                'po_amount' => 170400.00,
                'invoice_amount' => 170400.00,
                'variance' => 0.0,
                'status' => 'Matched', // Green
                'supplier_initials' => 'SG',
            ],
            [
                'po_number' => 'PO-2024-00014',
                'po_date' => '21 Jun 2024',
                'supplier' => 'Agri-Source International',
                'commodity' => 'Sorghum',
                'payment_terms' => 'Net 45',
                'warehouse' => 'Bulawayo Grain Silo',
                'grn_number' => 'GRN-2024-03362',
                'grn_date' => '26 Jun 2024',
                'invoice_number' => 'INV-AS-2293',
                'invoice_date' => '27 Jun 2024',
                'po_amount' => 205500.00,
                'invoice_amount' => 205500.00,
                'variance' => -20500.00,
                'status' => 'Partial Match', // Orange
                'supplier_initials' => 'AS',
            ],
            [
                'po_number' => 'PO-2024-00028',
                'po_date' => '22 Jun 2024',
                'supplier' => 'Limpopo Harvest Co.',
                'commodity' => 'Groundnuts',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Masvingo Depot',
                'grn_number' => null,
                'grn_date' => null,
                'invoice_number' => null,
                'invoice_date' => null,
                'po_amount' => 88000.00,
                'invoice_amount' => 0.0,
                'variance' => 0.0,
                'status' => 'Pending Receipt', // Purple
                'supplier_initials' => 'LH',
            ],
            [
                'po_number' => 'PO-2024-00033', // Highland Agricultural shares this number in the image
                'po_date' => '23 Jun 2024',
                'supplier' => 'Highland Agricultural',
                'commodity' => 'Barley',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Harare Central Depot',
                'grn_number' => 'GRN-2024-03301',
                'grn_date' => '27 Jun 2024',
                'invoice_number' => 'INV-HL-5547',
                'invoice_date' => '28 Jun 2024',
                'po_amount' => 231000.00,
                'invoice_amount' => 231000.00,
                'variance' => 0.0,
                'status' => 'Matched', // Green
                'supplier_initials' => 'HA',
            ],
            [
                'po_number' => 'PO-2024-00047',
                'po_date' => '24 Jun 2024',
                'supplier' => 'Delta Farm Supplies',
                'commodity' => 'Black-eyed Beans',
                'payment_terms' => 'Net 30',
                'warehouse' => 'Harare Central Depot',
                'grn_number' => 'GRN-2024-03304',
                'grn_date' => '28 Jun 2024',
                'invoice_number' => null,
                'invoice_date' => null,
                'po_amount' => 154600.00,
                'invoice_amount' => 0.0,
                'variance' => 0.0,
                'status' => 'Pending Invoice', // Purple
                'supplier_initials' => 'DF',
            ]
        ];
    }

    private function getDatabaseData(): array
    {
        $matches = InvoiceMatch::with([
            'supplier',
            'purchaseOrder.supplier',
            'deliveryReceipt',
            'invoice',
            'supplierInvoice',
        ])->latest('matched_at')->latest()->get();

        return $matches->map(function ($match) {
            $purchaseOrder = $match->purchaseOrder;
            $supplierName = $match->supplier?->supplier_name
                ?? $purchaseOrder?->supplier?->supplier_name
                ?? $purchaseOrder?->supplier?->name
                ?? 'Unknown';
            $receipt = $match->deliveryReceipt;
            $invoice = $match->invoice ?? $match->supplierInvoice;
            $poDate = $purchaseOrder?->order_date?->format('d M Y')
                ?? $purchaseOrder?->issued_at?->format('d M Y')
                ?? null;
            $invoiceDate = null;

            if ($match->invoice) {
                $invoiceDate = $match->invoice->received_at?->format('d M Y');
            } elseif ($match->supplierInvoice) {
                $invoiceDate = $match->supplierInvoice->invoice_date?->format('d M Y');
            }

            return [
                'match_id' => $match->id,
                'is_mock' => false,
                'po_number' => $purchaseOrder?->po_number,
                'po_date' => $poDate,
                'supplier' => $supplierName,
                'commodity' => $purchaseOrder?->items?->first()?->name ?? 'Goods Receipt',
                'payment_terms' => $purchaseOrder?->paymentTerm?->term_code ?? 'N/A',
                'warehouse' => $receipt?->location ?? 'Receiving',
                'grn_number' => $receipt?->dr_number,
                'grn_date' => $receipt?->received_at?->format('d M Y'),
                'invoice_number' => $invoice?->invoice_number ?? null,
                'invoice_date' => $invoiceDate,
                'po_amount' => (float) ($match->po_total ?: $purchaseOrder?->total ?: 0),
                'invoice_amount' => (float) ($match->invoice_total ?: $invoice?->amount ?: 0),
                'variance' => (float) $match->variance_amount,
                'status' => ucwords(str_replace('_', ' ', $match->match_status)),
                'supplier_initials' => $this->initials($supplierName),
            ];
        })->toArray();
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = array_slice(array_map(fn ($part) => strtoupper(substr($part, 0, 1)), $parts), 0, 2);

        return $letters ? implode('', $letters) : '??';
    }

    public function create(Request $request)
    {
        $purchaseOrders = PurchaseOrder::with([
            'supplier',
            'paymentTerm',
            'items',
            'poItems.product',
            'poItems.uom',
        ])->latest()->get();

        $selectedPurchaseOrder = null;
        $selectedPurchaseOrderId = $request->integer('purchase_order_id');

        if ($selectedPurchaseOrderId) {
            $selectedPurchaseOrder = $purchaseOrders->firstWhere('id', $selectedPurchaseOrderId);
        }

        return view('grim.receipt-create', compact('purchaseOrders', 'selectedPurchaseOrder'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_order_id' => ['required', 'exists:purchase_orders,id'],
            'dr_number' => ['required', 'string', 'max:100', 'unique:delivery_receipts,dr_number'],
            'received_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'invoice_number' => ['nullable', 'string', 'max:100'],
            'invoice_amount' => ['nullable', 'numeric', 'min:0'],
            'invoice_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_item_id' => ['nullable', 'exists:purchase_order_items,id'],
            'items.*.product_id' => ['nullable', 'exists:products,id'],
            'items.*.sku' => ['nullable', 'string', 'max:255'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.quantity_received' => ['required', 'numeric', 'min:0'],
            'items.*.quantity_accepted' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.condition_status' => ['nullable', 'string', 'max:100'],
            'items.*.remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $purchaseOrder = PurchaseOrder::with(['supplier', 'items', 'poItems.product', 'paymentTerm'])->findOrFail($data['purchase_order_id']);

        $result = DB::transaction(function () use ($data, $purchaseOrder, $request) {
            $receipt = DeliveryReceipt::create([
                'dr_number' => $data['dr_number'],
                'purchase_order_id' => $purchaseOrder->id,
                'received_at' => $data['received_at'],
                'location' => $data['location'] ?? null,
                'items' => $data['items'],
            ]);

            $receiptTotal = 0;
            foreach ($data['items'] as $item) {
                $unitPrice = (float) ($item['unit_price'] ?? 0);
                $acceptedQty = (float) $item['quantity_accepted'];
                $lineTotal = round($acceptedQty * $unitPrice, 2);

                DeliveryReceiptItem::create([
                    'delivery_receipt_id' => $receipt->id,
                    'purchase_order_item_id' => $item['purchase_order_item_id'] ?? null,
                    'product_id' => $item['product_id'] ?? null,
                    'sku' => $item['sku'] ?? null,
                    'name' => $item['name'],
                    'quantity_received' => $item['quantity_received'],
                    'quantity_accepted' => $item['quantity_accepted'],
                    'unit_price' => $unitPrice ?: null,
                    'line_total' => $lineTotal,
                    'condition_status' => $item['condition_status'] ?? null,
                    'remarks' => $item['remarks'] ?? null,
                ]);

                $receiptTotal += $lineTotal;
            }

            $invoice = null;
            $supplierInvoice = null;
            if (! empty($data['invoice_number'])) {
                $invoice = Invoice::firstOrCreate(
                    ['invoice_number' => $data['invoice_number']],
                    [
                        'supplier_id' => $purchaseOrder->supplier_id,
                        'purchase_order_id' => $purchaseOrder->id,
                        'amount' => $data['invoice_amount'] ?? $receiptTotal,
                        'received_at' => $data['invoice_date'] ?? $data['received_at'],
                    ]
                );

                $supplierInvoice = SupplierInvoice::firstOrCreate(
                    [
                        'supplier_id' => $purchaseOrder->supplier_id,
                        'po_id' => $purchaseOrder->id,
                        'invoice_number' => $data['invoice_number'],
                    ],
                    [
                        'invoice_date' => $data['invoice_date'] ?? $data['received_at'],
                        'due_date' => $data['due_date'] ?? null,
                    ]
                );
            }

            $invoiceTotal = (float) ($data['invoice_amount'] ?? ($invoice?->amount ?? 0));
            $poTotal = (float) ($purchaseOrder->total ?? 0);
            $variance = $invoice
                ? round($invoiceTotal - $receiptTotal, 2)
                : round($receiptTotal - $poTotal, 2);

            $status = $this->determineMatchStatus($poTotal, $receiptTotal, $invoiceTotal, (bool) $invoice);

            $match = InvoiceMatch::create([
                'supplier_id' => $purchaseOrder->supplier_id,
                'purchase_order_id' => $purchaseOrder->id,
                'delivery_receipt_id' => $receipt->id,
                'invoice_id' => $invoice?->id,
                'supplier_invoice_id' => $supplierInvoice?->id,
                'matched_by' => Auth::id(),
                'match_status' => $status,
                'po_total' => $poTotal,
                'receipt_total' => $receiptTotal,
                'invoice_total' => $invoiceTotal,
                'variance_amount' => $variance,
                'matched_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            return [$receipt, $match];
        });

        return redirect()->route('matching.index', ['selected_po' => $purchaseOrder->po_number])
            ->with('status', 'Goods receipt and invoice match saved successfully.');
    }

    private function determineMatchStatus(float $poTotal, float $receiptTotal, float $invoiceTotal, bool $hasInvoice): string
    {
        $poVariance = abs($receiptTotal - $poTotal);
        $invoiceVariance = $hasInvoice ? abs($invoiceTotal - $receiptTotal) : 0;
        $tolerance = 0.01;

        if (! $hasInvoice) {
            return $poVariance <= $tolerance ? 'pending_invoice' : 'pending_invoice';
        }

        if ($poVariance <= $tolerance && $invoiceVariance <= $tolerance) {
            return 'matched';
        }

        if ($poVariance <= $tolerance || $invoiceVariance <= $tolerance) {
            return 'partial_match';
        }

        return 'mismatch';
    }

    public function index(Request $request)
    {
        $statusFilter = $request->input('status', 'All');
        $searchQuery = $request->input('search');
        $supplierFilter = $request->input('supplier');

        $allData = $this->getDatabaseData();

        if (empty($allData)) {
            $allData = array_map(function ($item) {
                $item['match_id'] = null;
                $item['is_mock'] = true;

                return $item;
            }, $this->getMockData());
        }
        $filteredData = $allData;

        // Apply Status Filter
        if ($statusFilter !== 'All') {
            $filteredData = array_filter($filteredData, function ($item) use ($statusFilter) {
                return strtolower($item['status']) === strtolower($statusFilter);
            });
        }

        // Apply Supplier Filter
        if ($supplierFilter && $supplierFilter !== 'All Suppliers') {
            $filteredData = array_filter($filteredData, function ($item) use ($supplierFilter) {
                return $item['supplier'] === $supplierFilter;
            });
        }

        // Apply Search Query
        if ($searchQuery) {
            $searchQuery = strtolower($searchQuery);
            $filteredData = array_filter($filteredData, function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['po_number']), $searchQuery) ||
                       str_contains(strtolower($item['supplier']), $searchQuery) ||
                       str_contains(strtolower($item['commodity']), $searchQuery) ||
                       str_contains(strtolower($item['grn_number'] ?? ''), $searchQuery) ||
                       str_contains(strtolower($item['invoice_number'] ?? ''), $searchQuery);
            });
        }

        // Extract list of unique suppliers for the filter dropdown
        $suppliersList = array_unique(array_column($allData, 'supplier'));
        sort($suppliersList);

        // Find active record for details panel (default to first matching or first item)
        $selectedPo = $request->input('selected_po');
        $selectedRecord = null;
        if ($selectedPo) {
            foreach ($allData as $item) {
                // To avoid duplication conflicts since PO-2024-00033 appears twice,
                // we can match both PO and Supplier to get the unique record.
                $itemKey = $item['po_number'] . '-' . str_replace(' ', '', $item['supplier']);
                if ($itemKey === $selectedPo || $item['po_number'] === $selectedPo) {
                    $selectedRecord = $item;
                    break;
                }
            }
        }
        
        if (!$selectedRecord && !empty($filteredData)) {
            $selectedRecord = reset($filteredData);
        }

        // If it's an AJAX request (e.g. for dynamic row-click or search), return JSON
        if ($request->ajax()) {
            return response()->json([
                'records' => array_values($filteredData),
                'count' => count($filteredData),
                'selected' => $selectedRecord
            ]);
        }

        return view('grim::dashboard', [
            'records' => $filteredData,
            'allRecords' => $allData,
            'suppliers' => $suppliersList,
            'selectedRecord' => $selectedRecord,
            'currentStatus' => $statusFilter,
            'currentSearch' => $searchQuery,
            'currentSupplier' => $supplierFilter
        ]);
    }

    public function action(Request $request, InvoiceMatch $invoiceMatch)
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve_payment,raise_dispute,request_credit_note,send_reminder'],
        ]);

        $action = $data['action'];
        $statusToSet = null;
        $message = 'Action completed.';

        switch ($action) {
            case 'approve_payment':
                $statusToSet = 'matched';
                $message = 'Record marked as approved for payment.';
                break;
            case 'raise_dispute':
                $statusToSet = 'mismatch';
                $message = 'Dispute raised for this match record.';
                break;
            case 'request_credit_note':
                $statusToSet = 'partial_match';
                $message = 'Credit note request logged.';
                break;
            case 'send_reminder':
                $message = 'Reminder logged for follow-up.';
                break;
        }

        $invoiceMatch->notes = $this->appendActionNote(
            $invoiceMatch->notes,
            $action,
            Auth::user()
        );

        if ($statusToSet !== null) {
            $invoiceMatch->match_status = $statusToSet;
            $invoiceMatch->matched_at = now();
        }

        $invoiceMatch->save();

        return back()->with('status', $message);
    }

    private function appendActionNote(?string $existingNotes, string $action, ?User $actor): string
    {
        $actorName = $actor?->name ?? 'System';
        $timestamp = now()->format('Y-m-d H:i');
        $actionLabel = str_replace('_', ' ', $action);
        $line = "[{$timestamp}] {$actorName}: {$actionLabel}";

        if (blank($existingNotes)) {
            return $line;
        }

        return $existingNotes . PHP_EOL . $line;
    }
}
