@extends('layouts.master')

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
@endpush

@push('styles')
<style>
    .receipt-shell {
        padding: 24px;
        display: grid;
        gap: 20px;
        grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
        min-height: calc(100vh - 88px);
        background:
            radial-gradient(circle at top left, rgba(30, 125, 67, 0.18), transparent 30%),
            linear-gradient(180deg, #f7fbf7 0%, #eef6f0 100%);
    }

    .receipt-card {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(20, 76, 42, 0.08);
        border-radius: 24px;
        box-shadow: 0 18px 50px rgba(18, 61, 35, 0.08);
        overflow: hidden;
    }

    .receipt-header {
        padding: 24px 24px 18px;
        border-bottom: 1px solid rgba(20, 76, 42, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .receipt-header h1 {
        margin: 0;
        font-size: 1.45rem;
        color: #183828;
    }

    .receipt-header p {
        margin: 6px 0 0;
        color: #667085;
        font-size: 0.92rem;
    }

    .receipt-body {
        padding: 24px;
        display: grid;
        gap: 18px;
    }

    .grid-2 {
        display: grid;
        gap: 16px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .grid-3 {
        display: grid;
        gap: 16px;
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .field label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #274334;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        border: 1px solid #d6e1d7;
        border-radius: 14px;
        background: #fff;
        padding: 12px 14px;
        font: inherit;
        color: #183828;
    }

    .field textarea {
        min-height: 92px;
        resize: vertical;
    }

    .items-card {
        background: #f7fbf8;
        border: 1px solid #d9e7dd;
        border-radius: 20px;
        padding: 18px;
    }

    .items-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .items-head h2 {
        margin: 0;
        font-size: 1.02rem;
        color: #183828;
    }

    .btn-primary {
        border: none;
        border-radius: 14px;
        padding: 11px 15px;
        background: #1e7d43;
        color: #fff;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-secondary {
        border: 1px solid #c9d8cc;
        border-radius: 14px;
        padding: 11px 15px;
        background: #fff;
        color: #274334;
        font-weight: 700;
        cursor: pointer;
    }

    .item-row {
        display: grid;
        gap: 12px;
        grid-template-columns: 1.2fr 1fr 1fr 1fr 1fr 1fr 0.7fr auto;
        align-items: end;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px dashed #d7e3d9;
    }

    .summary-panel {
        display: grid;
        gap: 16px;
        align-content: start;
    }

    .summary-box {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(20, 76, 42, 0.08);
        border-radius: 24px;
        padding: 20px;
        box-shadow: 0 18px 50px rgba(18, 61, 35, 0.08);
    }

    .summary-box h3 {
        margin: 0 0 10px;
        font-size: 1rem;
        color: #183828;
    }

    .po-list {
        display: grid;
        gap: 12px;
    }

    .po-tile {
        padding: 14px;
        border-radius: 18px;
        background: #f8fbf8;
        border: 1px solid #dde8df;
        cursor: pointer;
    }

    .po-tile.active {
        border-color: #1e7d43;
        box-shadow: inset 0 0 0 1px #1e7d43;
    }

    .po-meta {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #667085;
        font-size: 0.85rem;
        margin-top: 8px;
    }

    .muted {
        color: #667085;
    }

    @media (max-width: 1200px) {
        .receipt-shell { grid-template-columns: 1fr; }
        .item-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endpush

@section('title', 'Record Goods Receipt')

@section('content')
<div class="receipt-shell">
    <div class="receipt-card">
        <div class="receipt-header">
            <div>
                <h1>Record Goods Receipt and Match Invoice</h1>
                <p>Capture the GRN, receipt lines, and invoice details in one transaction so the matching dashboard stays live.</p>
            </div>
            <a href="{{ route('matching.index') }}" class="btn-secondary" style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                <i data-lucide="arrow-left" style="width:16px;height:16px;"></i>
                Back to matching
            </a>
        </div>

        <form class="receipt-body" method="POST" action="{{ route('matching.store') }}" id="receipt-form">
            @csrf

            <div class="grid-2">
                <div class="field">
                    <label for="purchase_order_id">Purchase Order</label>
                    <select name="purchase_order_id" id="purchase_order_id" required>
                        <option value="">Select a purchase order</option>
                        @foreach($purchaseOrders as $purchaseOrder)
                            <option value="{{ $purchaseOrder->id }}" @selected(old('purchase_order_id', $selectedPurchaseOrder?->id) == $purchaseOrder->id)>
                                {{ $purchaseOrder->po_number }} - {{ $purchaseOrder->supplier->supplier_name ?? $purchaseOrder->supplier->name ?? 'Unknown supplier' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="dr_number">GRN Number</label>
                    <input type="text" name="dr_number" id="dr_number" value="{{ old('dr_number') }}" required>
                </div>
            </div>

            <div class="grid-3">
                <div class="field">
                    <label for="received_at">Received At</label>
                    <input type="datetime-local" name="received_at" id="received_at" value="{{ old('received_at', now()->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div class="field">
                    <label for="location">Receiving Location</label>
                    <input type="text" name="location" id="location" value="{{ old('location') }}" placeholder="Warehouse or receiving bay">
                </div>
                <div class="field">
                    <label for="invoice_number">Invoice Number</label>
                    <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" placeholder="Optional">
                </div>
            </div>

            <div class="grid-3">
                <div class="field">
                    <label for="invoice_amount">Invoice Amount</label>
                    <input type="number" step="0.01" min="0" name="invoice_amount" id="invoice_amount" value="{{ old('invoice_amount') }}" placeholder="Optional">
                </div>
                <div class="field">
                    <label for="invoice_date">Invoice Date</label>
                    <input type="date" name="invoice_date" id="invoice_date" value="{{ old('invoice_date') }}">
                </div>
                <div class="field">
                    <label for="due_date">Due Date</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}">
                </div>
            </div>

            <div class="items-card">
                <div class="items-head">
                    <h2>Receipt Lines</h2>
                    <button type="button" class="btn-primary" id="add-line-btn">
                        <i data-lucide="plus" style="width:16px;height:16px;"></i>
                        Add line
                    </button>
                </div>
                <div id="items-container"></div>
                <p class="muted" style="margin:8px 0 0;">Each line can be linked back to a PO item for 3-way matching.</p>
            </div>

            <div class="field">
                <label for="notes">Matching Notes</label>
                <textarea name="notes" id="notes" placeholder="Add discrepancy notes, inspection comments, or approval context">{{ old('notes') }}</textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;">
                <button type="submit" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
                    <i data-lucide="save" style="width:16px;height:16px;"></i>
                    Save Receipt and Match
                </button>
            </div>
        </form>
    </div>

    <aside class="summary-panel">
        <div class="summary-box">
            <h3>Selected Purchase Order</h3>
            <div id="po-summary" class="muted">Choose a PO to prefill item rows.</div>
        </div>

        <div class="summary-box">
            <h3>Available POs</h3>
            <div class="po-list" id="po-list">
                @foreach($purchaseOrders as $purchaseOrder)
                    @php
                        $poPayload = [
                            'id' => $purchaseOrder->id,
                            'po_number' => $purchaseOrder->po_number,
                            'supplier' => $purchaseOrder->supplier->supplier_name ?? $purchaseOrder->supplier->name ?? 'Unknown',
                            'total' => (float) $purchaseOrder->total,
                            'items' => $purchaseOrder->items->map(function ($item) {
                                return [
                                    'id' => $item->id,
                                    'name' => $item->name,
                                    'sku' => $item->sku,
                                    'product_id' => null,
                                    'unit_price' => (float) $item->unit_price,
                                ];
                            })->values(),
                        ];
                    @endphp
                    <div class="po-tile" data-po='@json($poPayload)'>
                        <div style="font-weight:700;color:#183828;">{{ $purchaseOrder->po_number }}</div>
                        <div class="po-meta">
                            <span>{{ $purchaseOrder->supplier->supplier_name ?? $purchaseOrder->supplier->name ?? 'Unknown' }}</span>
                            <span>${{ number_format((float) $purchaseOrder->total, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </aside>
</div>

<template id="item-template">
    <div class="item-row">
        <div class="field">
            <label>PO Item</label>
            <select name="items[__INDEX__][purchase_order_item_id]" class="po-item-select">
                <option value="">Select item</option>
            </select>
        </div>
        <div class="field">
            <label>Item Name</label>
            <input type="text" name="items[__INDEX__][name]" required>
        </div>
        <div class="field">
            <label>Qty Received</label>
            <input type="number" step="0.01" min="0" name="items[__INDEX__][quantity_received]" required>
        </div>
        <div class="field">
            <label>Qty Accepted</label>
            <input type="number" step="0.01" min="0" name="items[__INDEX__][quantity_accepted]" required>
        </div>
        <div class="field">
            <label>Unit Price</label>
            <input type="number" step="0.01" min="0" name="items[__INDEX__][unit_price]">
        </div>
        <div class="field">
            <label>Condition</label>
            <input type="text" name="items[__INDEX__][condition_status]" placeholder="OK / Damaged">
        </div>
        <div class="field">
            <label>Remarks</label>
            <input type="text" name="items[__INDEX__][remarks]" placeholder="Optional">
        </div>
        <button type="button" class="btn-secondary remove-line-btn">Remove</button>
        <input type="hidden" name="items[__INDEX__][product_id]" class="item-product-id">
        <input type="hidden" name="items[__INDEX__][sku]" class="item-sku">
    </div>
</template>
@endsection

@section('scripts')
<script>
    @php
        $purchaseOrdersPayload = $purchaseOrders->map(function ($purchaseOrder) {
            return [
                'id' => $purchaseOrder->id,
                'po_number' => $purchaseOrder->po_number,
                'supplier' => $purchaseOrder->supplier->supplier_name ?? $purchaseOrder->supplier->name ?? 'Unknown',
                'total' => (float) $purchaseOrder->total,
                'items' => $purchaseOrder->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'sku' => $item->sku,
                        'product_id' => null,
                        'unit_price' => (float) $item->unit_price,
                    ];
                })->values(),
            ];
        })->values();
    @endphp

    const purchaseOrderSelect = document.getElementById('purchase_order_id');
    const poSummary = document.getElementById('po-summary');
    const poList = document.getElementById('po-list');
    const itemsContainer = document.getElementById('items-container');
    const addLineBtn = document.getElementById('add-line-btn');
    const itemTemplate = document.getElementById('item-template');
    const purchaseOrders = @json($purchaseOrdersPayload);

    function getSelectedPo() {
        return purchaseOrders.find((po) => String(po.id) === String(purchaseOrderSelect.value));
    }

    function renderPoSummary() {
        const selected = getSelectedPo();
        if (!selected) {
            poSummary.innerHTML = '<span class="muted">Choose a PO to prefill item rows.</span>';
            return;
        }

        const items = selected.items.map((item) => `<li>${item.name} (${item.sku || 'no SKU'})</li>`).join('');
        poSummary.innerHTML = `
            <div style="font-weight:700;color:#183828;">${selected.po_number}</div>
            <div class="muted" style="margin-top:6px;">${selected.supplier}</div>
            <div style="margin-top:10px;font-size:0.9rem;">Total: $${Number(selected.total).toFixed(2)}</div>
            <div style="margin-top:10px;">
                <div style="font-size:0.8rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#274334;">PO Items</div>
                <ul style="margin:8px 0 0 18px;color:#475467;">${items || '<li>No items on this PO</li>'}</ul>
            </div>
        `;
    }

    function fillLineSelect(row, selectedPo) {
        const select = row.querySelector('.po-item-select');
        const productIdInput = row.querySelector('.item-product-id');
        const skuInput = row.querySelector('.item-sku');

        select.innerHTML = '<option value="">Select item</option>';
        if (!selectedPo) return;

        selectedPo.items.forEach((item) => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = `${item.name} (${item.sku || 'no SKU'})`;
            option.dataset.productId = item.product_id || '';
            option.dataset.sku = item.sku || '';
            option.dataset.unitPrice = item.unit_price || 0;
            select.appendChild(option);
        });

        select.addEventListener('change', () => {
            const option = select.selectedOptions[0];
            productIdInput.value = option?.dataset.productId || '';
            skuInput.value = option?.dataset.sku || '';
            const priceField = row.querySelector('input[name$="[unit_price]"]');
            if (option?.dataset.unitPrice) {
                priceField.value = option.dataset.unitPrice;
            }
            const nameField = row.querySelector('input[name$="[name]"]');
            if (option && option.value) {
                nameField.value = option.textContent.split(' (')[0];
            }
        });
    }

    function addLine() {
        const index = itemsContainer.querySelectorAll('.item-row').length;
        const html = itemTemplate.innerHTML.replaceAll('__INDEX__', index);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const row = wrapper.firstElementChild;
        itemsContainer.appendChild(row);

        const removeBtn = row.querySelector('.remove-line-btn');
        removeBtn.addEventListener('click', () => row.remove());

        fillLineSelect(row, getSelectedPo());
    }

    purchaseOrderSelect.addEventListener('change', () => {
        renderPoSummary();
        itemsContainer.querySelectorAll('.item-row').forEach((row) => fillLineSelect(row, getSelectedPo()));
    });

    addLineBtn.addEventListener('click', addLine);

    poList.addEventListener('click', (event) => {
        const tile = event.target.closest('.po-tile');
        if (!tile) return;

        poList.querySelectorAll('.po-tile').forEach((item) => item.classList.remove('active'));
        tile.classList.add('active');
        const po = JSON.parse(tile.dataset.po);
        purchaseOrderSelect.value = po.id;
        renderPoSummary();
        itemsContainer.querySelectorAll('.item-row').forEach((row) => fillLineSelect(row, getSelectedPo()));
    });

    if (!itemsContainer.querySelector('.item-row')) {
        addLine();
    }

    renderPoSummary();
    lucide.createIcons();
</script>
@endsection