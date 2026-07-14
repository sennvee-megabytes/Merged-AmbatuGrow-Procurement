@extends('layouts.master')

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
@endpush

@push('styles')
<style>
    main.flex-1 {
        padding: 0 !important;
        overflow: hidden !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }
    
    /* Force full-screen fixed dashboard layout with scrollable zones */
    .grim-page {
        display: flex;
        flex-direction: column;
        height: 100vh;
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        min-width: 0;
    }

    .main-content {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        min-width: 0;
    }

    .dashboard-body {
        flex-grow: 1;
        display: flex;
        height: 0;
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        min-width: 0;
    }

    .dashboard-viewport {
        flex-grow: 1;
        padding: 24px;
        overflow-y: auto;
        overflow-x: hidden;
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
        max-width: 100%;
    }

    .matching-summary-panel {
        width: 320px;
        flex-shrink: 0;
        height: 100%;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        border-left: 1px solid var(--border-color);
        background-color: #ffffff;
    }

    /* Match the header color of Goods Receipt to other modules (brand green) */
    .top-bar-unified {
        background-color: #1e7d43 !important;
    }

    /* Force all dashboard children to respect boundaries and scroll table horizontally */
    .kpi-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .filter-bar {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
    }
    .table-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
    }
    .table-wrapper {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important; /* Make table not scrollable */
    }
    .records-table {
        width: 100% !important;
        table-layout: fixed !important; /* Force exact column widths */
    }
    .records-table th, .records-table td {
        padding: 10px 6px !important;
        font-size: 0.72rem !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
    }
    .records-table th {
        font-size: 0.65rem !important;
    }
    .sub-info {
        font-size: 0.62rem !important;
    }
    .status-badge {
        padding: 3px 6px !important;
        font-size: 0.65rem !important;
        gap: 4px !important;
    }
    .status-badge i {
        width: 11px !important;
        height: 11px !important;
    }

    /* Fixed percentage widths for columns to prevent any overflow */
    .records-table th:nth-child(1), .records-table td:nth-child(1) { width: 13% !important; }
    .records-table th:nth-child(2), .records-table td:nth-child(2) { width: 20% !important; }
    .records-table th:nth-child(3), .records-table td:nth-child(3) { width: 13% !important; }
    .records-table th:nth-child(4), .records-table td:nth-child(4) { width: 13% !important; }
    .records-table th:nth-child(5), .records-table td:nth-child(5) { width: 11% !important; }
    .records-table th:nth-child(6), .records-table td:nth-child(6) { width: 11% !important; }
    .records-table th:nth-child(7), .records-table td:nth-child(7) { width: 6% !important; }
    .records-table th:nth-child(8), .records-table td:nth-child(8) { width: 10% !important; }
    .records-table th:nth-child(9), .records-table td:nth-child(9) { width: 3% !important; }
    
    /* Ensure body doesn't overflow horizontally */
    body {
        overflow-x: hidden !important;
    }

    .extra-filters {
        width: 100%;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background: #ffffff;
    }

    .extra-filters.is-open {
        display: flex;
    }

    .extra-filters-left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .extra-filter-input,
    .extra-filter-select {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 0.76rem;
        color: #1f2937;
        background: #f8fafc;
        min-width: 132px;
    }

    .summary-actions {
        display: grid;
        gap: 8px;
    }

    .btn-action {
        width: 100%;
        border: 1px solid transparent;
        padding: 11px 12px;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-action-primary {
        background-color: var(--dark-green);
        color: #ffffff;
    }

    .btn-action-primary:hover {
        background-color: var(--dark-green-hover);
    }

    .btn-action-warn {
        background-color: #f97316;
        color: #ffffff;
    }

    .btn-action-warn:hover {
        background-color: #ea580c;
    }

    .btn-action-outline {
        background-color: #ffffff;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .btn-action-outline:hover {
        background-color: #f8fafc;
    }
</style>
@endpush

@section('title', 'Goods Receipt & Invoice Matching')

@section('content')
<div class="grim-page">
    <div class="main-content">
        <!-- Dashboard Body -->
        <div class="dashboard-body">
            <!-- Left Viewport -->
            <div class="dashboard-viewport">
                
                <!-- KPI cards -->
                <section class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon-wrapper">
                                <i data-lucide="shopping-cart" style="width:20px;height:20px;"></i>
                            </div>
                            <span class="kpi-trend trend-up">
                                <i data-lucide="trending-up" style="width:10px;height:10px;"></i>
                                +12% vs last month
                            </span>
                        </div>
                        <div class="kpi-body">
                            <div class="kpi-value">284</div>
                            <div class="kpi-title">Total Purchase Orders</div>
                            <div class="kpi-subtext">This Month</div>
                        </div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon-wrapper">
                                <i data-lucide="check-circle-2" style="width:20px;height:20px;"></i>
                            </div>
                            <span class="kpi-trend trend-up">
                                <i data-lucide="trending-up" style="width:10px;height:10px;"></i>
                                +5.2% vs last month
                            </span>
                        </div>
                        <div class="kpi-body">
                            <div class="kpi-value">201</div>
                            <div class="kpi-title">Fully Matched</div>
                            <div class="kpi-subtext">70.8% Match Rate</div>
                        </div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon-wrapper">
                                <i data-lucide="clock" style="width:20px;height:20px;"></i>
                            </div>
                            <span class="kpi-trend trend-down">
                                <i data-lucide="trending-down" style="width:10px;height:10px;"></i>
                                -3 vs yesterday
                            </span>
                        </div>
                        <div class="kpi-body">
                            <div class="kpi-value">47</div>
                            <div class="kpi-title">Pending Action</div>
                            <div class="kpi-subtext">16.5% of Total</div>
                        </div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon-wrapper">
                                <i data-lucide="alert-circle" style="width:20px;height:20px;"></i>
                            </div>
                            <span class="kpi-trend trend-mismatch">
                                <i data-lucide="trending-up" style="width:10px;height:10px;"></i>
                                +4 vs last month
                            </span>
                        </div>
                        <div class="kpi-body">
                            <div class="kpi-value">36</div>
                            <div class="kpi-title">Mismatches</div>
                            <div class="kpi-subtext">Require Review</div>
                        </div>
                    </div>
                </section>

                <!-- Filter Row -->
                <section class="filter-bar">
                    <div class="filter-left">
                        <div class="search-container">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" id="search-input" class="search-input" placeholder="Search PO, GRN, Invoice, Supplier..." value="{{ $currentSearch }}">
                        </div>
                        
                        <select id="supplier-select" class="select-supplier">
                            <option value="All Suppliers">All Suppliers</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier }}" {{ $currentSupplier == $supplier ? 'selected' : '' }}>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-tabs-wrapper">
                        <button class="tab-btn {{ $currentStatus == 'All' ? 'active' : '' }}" data-status="All">All</button>
                        <button class="tab-btn {{ $currentStatus == 'Matched' ? 'active' : '' }}" data-status="Matched">Matched</button>
                        <button class="tab-btn {{ $currentStatus == 'Partial Match' ? 'active' : '' }}" data-status="Partial Match">Partial Match</button>
                        <button class="tab-btn {{ $currentStatus == 'Pending Invoice' ? 'active' : '' }}" data-status="Pending Invoice">Pending Invoice</button>
                        <button class="tab-btn {{ $currentStatus == 'Pending Receipt' ? 'active' : '' }}" data-status="Pending Receipt">Pending Receipt</button>
                        <button class="tab-btn {{ $currentStatus == 'Mismatch' ? 'active' : '' }}" data-status="Mismatch">Mismatch</button>
                    </div>

                    <div class="filter-right">
                        <a href="{{ route('matching.create') }}" class="action-btn-outline" style="text-decoration:none;">
                            <i data-lucide="plus-circle" style="width:14px;height:14px;"></i>
                            <span>Record GRN</span>
                        </a>
                        <button id="more-filters-btn" class="action-btn-outline">
                            <i data-lucide="sliders-horizontal" style="width:14px;height:14px;"></i>
                            <span>More Filters</span>
                        </button>
                        <button id="refresh-btn" class="action-btn-outline refresh-btn">
                            <i data-lucide="refresh-cw" style="width:14px;height:14px;"></i>
                        </button>
                    </div>
                </section>

                @php
                    $warehouses = collect($allRecords)->pluck('warehouse')->filter()->unique()->sort()->values();
                @endphp

                <section id="extra-filters" class="extra-filters">
                    <div class="extra-filters-left">
                        <input id="filter-date-from" class="extra-filter-input" type="date" aria-label="From date">
                        <span style="font-size:0.74rem;color:#64748b;">to</span>
                        <input id="filter-date-to" class="extra-filter-input" type="date" aria-label="To date">
                        <select id="filter-warehouse" class="extra-filter-select" aria-label="Warehouse">
                            <option value="All Warehouses">All Warehouses</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse }}">{{ $warehouse }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button id="clear-extra-filters" class="action-btn-outline" type="button" style="padding:7px 10px;">
                        <i data-lucide="x" style="width:13px;height:13px;"></i>
                    </button>
                </section>

                <!-- Table Card -->
                <section class="table-card">
                    <div class="table-header-row">
                        <div>
                            <h3>Matching Records</h3>
                            <p id="records-count">{{ count($records) }} records found</p>
                        </div>
                        <button id="sort-btn" class="action-btn-outline" style="padding: 6px 12px; font-size: 0.75rem;">
                            <i data-lucide="arrow-up-down" style="width:12px;height:12px;"></i>
                            <span id="sort-label">Sort: Date</span>
                        </button>
                    </div>
                    
                    <div class="table-wrapper">
                        <table class="records-table" style="table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 13%;">PO Number</th>
                                    <th style="width: 20%;">Supplier / Commodity</th>
                                    <th style="width: 13%;">GRN Number</th>
                                    <th style="width: 13%;">Invoice Number</th>
                                    <th style="width: 11%;">PO Amount</th>
                                    <th style="width: 11%;">Invoice Amount</th>
                                    <th style="width: 6%;">Variance</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 3%;"></th>
                                </tr>
                            </thead>
                            <tbody id="records-tbody">
                                @forelse($records as $record)
                                    @php
                                        $rowKey = $record['po_number'] . '-' . str_replace(' ', '', $record['supplier']);
                                        $isSelected = ($selectedRecord && $selectedRecord['po_number'] == $record['po_number'] && $selectedRecord['supplier'] == $record['supplier']);
                                    @endphp
                                    <tr class="{{ $isSelected ? 'selected' : '' }}" data-key="{{ $rowKey }}">
                                        <td class="col-po">
                                            {{ $record['po_number'] }}
                                            <span class="sub-info">{{ $record['po_date'] }}</span>
                                        </td>
                                        <td class="col-supplier">
                                            {{ $record['supplier'] }}
                                            <span class="sub-info">{{ $record['commodity'] }}</span>
                                        </td>
                                        <td>
                                            @if($record['grn_number'])
                                                {{ $record['grn_number'] }}
                                                <span class="sub-info">{{ $record['grn_date'] }}</span>
                                            @else
                                                <span style="color:#9ca3af;font-style:italic;">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($record['invoice_number'])
                                                {{ $record['invoice_number'] }}
                                                <span class="sub-info">{{ $record['invoice_date'] }}</span>
                                            @else
                                                <span style="color:#9ca3af;font-style:italic;">—</span>
                                            @endif
                                        </td>
                                        <td class="col-amount">${{ number_format($record['po_amount'], 2) }}</td>
                                        <td class="col-amount">
                                            @if($record['invoice_amount'] > 0)
                                                ${{ number_format($record['invoice_amount'], 2) }}
                                            @else
                                                <span style="color:#9ca3af;font-style:italic;">—</span>
                                            @endif
                                        </td>
                                        <td class="col-variance">
                                            @if($record['variance'] > 0)
                                                <span class="variance-mismatch">+${{ number_format($record['variance'], 2) }}</span>
                                            @elseif($record['variance'] < 0)
                                                <span class="variance-partial">-${{ number_format(abs($record['variance']), 2) }}</span>
                                            @else
                                                <span style="color:#9ca3af;">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($record['status'] == 'Matched')
                                                <span class="status-badge badge-matched">
                                                    <i data-lucide="check-circle-2"></i>
                                                    <span>Matched</span>
                                                </span>
                                            @elseif($record['status'] == 'Partial Match')
                                                <span class="status-badge badge-partial">
                                                    <i data-lucide="alert-circle"></i>
                                                    <span>Partial Match</span>
                                                </span>
                                            @elseif($record['status'] == 'Mismatch')
                                                <span class="status-badge badge-mismatch">
                                                    <i data-lucide="x-circle"></i>
                                                    <span>Mismatch</span>
                                                </span>
                                            @else
                                                <span class="status-badge badge-pending">
                                                    <i data-lucide="clock"></i>
                                                    <span>{{ $record['status'] }}</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="col-action">
                                            <i data-lucide="eye" style="width:16px;height:16px;"></i>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                            No matching records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        <span class="pagination-info">Showing <span id="showing-count">{{ count($records) }}</span> of 10 records</span>
                        <div class="pagination-controls">
                            <a href="#" class="page-link active">1</a>
                            <a href="#" class="page-link">2</a>
                            <a href="#" class="page-link">3</a>
                            <span style="color:var(--text-muted);padding:0 4px;font-size:0.8rem;">...</span>
                            <a href="#" class="page-link">29</a>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Right Detail Summary Panel -->
            <aside class="matching-summary-panel" id="summary-panel">
                @if($selectedRecord)
                    <div class="summary-header">
                        <div class="summary-title-block">
                            <h3>Matching Summary</h3>
                            <p id="summary-po-num">{{ $selectedRecord['po_number'] }}</p>
                        </div>
                        <button class="close-btn" id="close-summary-btn">
                            <i data-lucide="x" style="width:20px;height:20px;"></i>
                        </button>
                    </div>

                    <div class="summary-body">
                        <!-- Match Status -->
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="summary-section-title" style="margin-bottom:0;">Match Status</span>
                            <div id="summary-status-badge">
                                @if($selectedRecord['status'] == 'Matched')
                                    <span class="status-badge badge-matched">
                                        <i data-lucide="check-circle-2"></i>
                                        <span>Matched</span>
                                    </span>
                                @elseif($selectedRecord['status'] == 'Partial Match')
                                    <span class="status-badge badge-partial">
                                        <i data-lucide="alert-circle"></i>
                                        <span>Partial Match</span>
                                    </span>
                                @elseif($selectedRecord['status'] == 'Mismatch')
                                    <span class="status-badge badge-mismatch">
                                        <i data-lucide="x-circle"></i>
                                        <span>Mismatch</span>
                                    </span>
                                @else
                                    <span class="status-badge badge-pending">
                                        <i data-lucide="clock"></i>
                                        <span>{{ $selectedRecord['status'] }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Supplier Details -->
                        <div>
                            <div class="summary-section-title">Supplier Details</div>
                            <div class="supplier-card">
                                <div class="supplier-avatar" id="summary-supplier-initials">{{ $selectedRecord['supplier_initials'] }}</div>
                                <div>
                                    <div class="supplier-name" id="summary-supplier-name">{{ $selectedRecord['supplier'] }}</div>
                                    <div class="supplier-commodity" id="summary-supplier-commodity">{{ $selectedRecord['commodity'] }}</div>
                                </div>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Payment Terms</span>
                                <span class="detail-value" id="summary-payment-terms">{{ $selectedRecord['payment_terms'] }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Warehouse</span>
                                <span class="detail-value" id="summary-warehouse">{{ $selectedRecord['warehouse'] }}</span>
                            </div>
                        </div>

                        <!-- Documents Section -->
                        <div>
                            <div class="summary-section-title">Documents</div>
                            <div class="docs-list">
                                <div class="doc-item">
                                    <div class="doc-info">
                                        <span class="doc-name">Purchase Order</span>
                                        <span class="doc-id" id="summary-doc-po-id">{{ $selectedRecord['po_number'] }}</span>
                                    </div>
                                    <span class="doc-date date-po" id="summary-doc-po-date">{{ $selectedRecord['po_date'] }}</span>
                                </div>
                                <div class="doc-item" id="summary-doc-grn-container" style="{{ $selectedRecord['grn_number'] ? '' : 'opacity: 0.6;' }}">
                                    <div class="doc-info">
                                        <span class="doc-name">Goods Receipt Note</span>
                                        <span class="doc-id" id="summary-doc-grn-id">{{ $selectedRecord['grn_number'] ?? 'Not Received' }}</span>
                                    </div>
                                    <span class="doc-date {{ $selectedRecord['grn_number'] ? 'date-grn' : 'date-missing' }}" id="summary-doc-grn-date">
                                        {{ $selectedRecord['grn_date'] ?? 'Pending' }}
                                    </span>
                                </div>
                                <div class="doc-item" id="summary-doc-invoice-container" style="{{ $selectedRecord['invoice_number'] ? '' : 'opacity: 0.6;' }}">
                                    <div class="doc-info">
                                        <span class="doc-name">Supplier Invoice</span>
                                        <span class="doc-id" id="summary-doc-invoice-id">{{ $selectedRecord['invoice_number'] ?? 'Not Invoiced' }}</span>
                                    </div>
                                    <span class="doc-date {{ $selectedRecord['invoice_number'] ? 'date-inv' : 'date-missing' }}" id="summary-doc-invoice-date">
                                        {{ $selectedRecord['invoice_date'] ?? 'Pending' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Amount Reconciliation -->
                        <div>
                            <div class="summary-section-title">Amount Reconciliation</div>
                            <div class="reconciliation-list">
                                <div class="recon-item">
                                    <div class="recon-header">
                                        <span class="recon-label">PO Value</span>
                                        <span class="recon-value" id="summary-recon-po-val">${{ number_format($selectedRecord['po_amount'], 2) }}</span>
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill bg-po-fill" style="width: 100%;"></div>
                                    </div>
                                </div>
                                <div class="recon-item">
                                    <div class="recon-header">
                                        <span class="recon-label">Received (GRN)</span>
                                        <span class="recon-value" id="summary-recon-grn-val">
                                            @if($selectedRecord['grn_number'])
                                                ${{ number_format($selectedRecord['po_amount'] + ($selectedRecord['variance'] < 0 ? $selectedRecord['variance'] : 0), 2) }}
                                            @else
                                                $0.00
                                            @endif
                                        </span>
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill bg-grn-fill" id="summary-recon-grn-progress" style="width: {{ $selectedRecord['grn_number'] ? ($selectedRecord['variance'] < 0 ? '90%' : '100%') : '0%' }};"></div>
                                    </div>
                                </div>
                                <div class="recon-item">
                                    <div class="recon-header">
                                        <span class="recon-label">Invoice Amount</span>
                                        <span class="recon-value" id="summary-recon-inv-val">
                                            ${{ number_format($selectedRecord['invoice_amount'], 2) }}
                                        </span>
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill bg-inv-fill" id="summary-recon-inv-progress" style="width: {{ $selectedRecord['invoice_amount'] > 0 ? ($selectedRecord['variance'] > 0 ? '100%' : ($selectedRecord['variance'] < 0 ? '90%' : '100%')) : '0%' }};"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Alert Card Note -->
                            <div id="summary-recon-alert" class="recon-alert {{ $selectedRecord['variance'] != 0 ? 'alert-variance' : 'alert-reconciled' }}">
                                <i data-lucide="{{ $selectedRecord['variance'] != 0 ? 'alert-triangle' : 'check' }}" style="width:16px;height:16px;"></i>
                                <span id="summary-recon-alert-text">
                                    @if($selectedRecord['variance'] > 0)
                                        Variance of +${{ number_format($selectedRecord['variance'], 2) }} detected
                                    @elseif($selectedRecord['variance'] < 0)
                                        Variance of -${{ number_format(abs($selectedRecord['variance']), 2) }} detected
                                    @else
                                        Amounts fully reconciled
                                    @endif
                                </span>
                            </div>

                            <!-- Payment Due Row -->
                            <div class="payment-due-row">
                                <span class="payment-due-label">
                                    <i data-lucide="calendar-days" style="width:14px;height:14px;color:var(--text-muted);"></i>
                                    <span>Payment Due</span>
                                </span>
                                <span class="payment-due-date" id="summary-payment-due">
                                    {{ $selectedRecord['invoice_date'] ? date('d M Y', strtotime($selectedRecord['invoice_date'] . ' + 30 days')) : 'Pending Documents' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="summary-footer">
                        <div id="summary-actions" class="summary-actions"></div>
                    </div>
                @else
                    <div style="display:flex; justify-content:center; align-items:center; height:100%; color:var(--text-muted); font-size:0.85rem;">
                        Select a record to view details
                    </div>
                @endif
            </aside>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const allRecords = {!! json_encode($allRecords) !!};
    let currentFilteredRecords = [...allRecords];
    let selectedRecordKey = "{{ $selectedRecord ? ($selectedRecord['po_number'] . '-' . str_replace(' ', '', $selectedRecord['supplier'])) : '' }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}";
    const actionUrlTemplate = "{{ route('matching.action', ['invoiceMatch' => '__MATCH_ID__']) }}";

    const searchInput = document.getElementById('search-input');
    const supplierSelect = document.getElementById('supplier-select');
    const tabButtons = document.querySelectorAll('.tab-btn');
    const recordsTbody = document.getElementById('records-tbody');
    const recordsCountEl = document.getElementById('records-count');
    const showingCountEl = document.getElementById('showing-count');
    const refreshBtn = document.getElementById('refresh-btn');
    const sortBtn = document.getElementById('sort-btn');
    const sortLabel = document.getElementById('sort-label');
    const moreFiltersBtn = document.getElementById('more-filters-btn');
    const extraFilters = document.getElementById('extra-filters');
    const filterDateFrom = document.getElementById('filter-date-from');
    const filterDateTo = document.getElementById('filter-date-to');
    const filterWarehouse = document.getElementById('filter-warehouse');
    const clearExtraFilters = document.getElementById('clear-extra-filters');

    const summaryPanel = document.getElementById('summary-panel');
    const summaryPoNum = document.getElementById('summary-po-num');
    const summaryStatusBadge = document.getElementById('summary-status-badge');
    const summarySupplierInitials = document.getElementById('summary-supplier-initials');
    const summarySupplierName = document.getElementById('summary-supplier-name');
    const summarySupplierCommodity = document.getElementById('summary-supplier-commodity');
    const summaryPaymentTerms = document.getElementById('summary-payment-terms');
    const summaryWarehouse = document.getElementById('summary-warehouse');
    const summaryDocPoId = document.getElementById('summary-doc-po-id');
    const summaryDocPoDate = document.getElementById('summary-doc-po-date');
    const summaryDocGrnContainer = document.getElementById('summary-doc-grn-container');
    const summaryDocGrnId = document.getElementById('summary-doc-grn-id');
    const summaryDocGrnDate = document.getElementById('summary-doc-grn-date');
    const summaryDocInvoiceContainer = document.getElementById('summary-doc-invoice-container');
    const summaryDocInvoiceId = document.getElementById('summary-doc-invoice-id');
    const summaryDocInvoiceDate = document.getElementById('summary-doc-invoice-date');
    const summaryReconPoVal = document.getElementById('summary-recon-po-val');
    const summaryReconGrnVal = document.getElementById('summary-recon-grn-val');
    const summaryReconGrnProgress = document.getElementById('summary-recon-grn-progress');
    const summaryReconInvVal = document.getElementById('summary-recon-inv-val');
    const summaryReconInvProgress = document.getElementById('summary-recon-inv-progress');
    const summaryReconAlert = document.getElementById('summary-recon-alert');
    const summaryReconAlertText = document.getElementById('summary-recon-alert-text');
    const summaryPaymentDue = document.getElementById('summary-payment-due');
    const summaryActions = document.getElementById('summary-actions');
    const closeSummaryBtn = document.getElementById('close-summary-btn');

    let activeStatus = "{{ $currentStatus }}";

    const sortModes = [
        {
            key: 'po_date_desc',
            label: 'Sort: Date ↓',
            compare: (a, b) => (parseDisplayDate(b.po_date)?.getTime() || 0) - (parseDisplayDate(a.po_date)?.getTime() || 0),
        },
        {
            key: 'po_date_asc',
            label: 'Sort: Date ↑',
            compare: (a, b) => (parseDisplayDate(a.po_date)?.getTime() || 0) - (parseDisplayDate(b.po_date)?.getTime() || 0),
        },
        {
            key: 'supplier_asc',
            label: 'Sort: Supplier A-Z',
            compare: (a, b) => String(a.supplier).localeCompare(String(b.supplier)),
        },
        {
            key: 'variance_desc',
            label: 'Sort: Variance ↓',
            compare: (a, b) => Math.abs(b.variance || 0) - Math.abs(a.variance || 0),
        },
    ];
    let activeSortIndex = 0;

    function getRowKey(record) {
        return record.po_number + '-' + record.supplier.replace(/\s+/g, '');
    }

    function normalizeStatus(status) {
        return String(status || '').trim().toLowerCase();
    }

    function parseDisplayDate(value) {
        if (!value) {
            return null;
        }

        const parsed = new Date(value);
        if (!Number.isNaN(parsed.getTime())) {
            return parsed;
        }

        return null;
    }

    function renderStatusBadge(status) {
        if (status === 'Matched') {
            return `<span class="status-badge badge-matched"><i data-lucide="check-circle-2"></i><span>Matched</span></span>`;
        }
        if (status === 'Partial Match') {
            return `<span class="status-badge badge-partial"><i data-lucide="alert-circle"></i><span>Partial Match</span></span>`;
        }
        if (status === 'Mismatch') {
            return `<span class="status-badge badge-mismatch"><i data-lucide="x-circle"></i><span>Mismatch</span></span>`;
        }
        return `<span class="status-badge badge-pending"><i data-lucide="clock"></i><span>${status}</span></span>`;
    }

    function submitMatchAction(record, actionName) {
        if (!record || !record.match_id) {
            alert('This row is demo data only. Create a real GRN record to use actions.');
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = actionUrlTemplate.replace('__MATCH_ID__', String(record.match_id));

        const tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = csrfToken;
        form.appendChild(tokenField);

        const actionField = document.createElement('input');
        actionField.type = 'hidden';
        actionField.name = 'action';
        actionField.value = actionName;
        form.appendChild(actionField);

        document.body.appendChild(form);
        form.submit();
    }

    function renderSummaryActions(record) {
        if (!summaryActions) {
            return;
        }

        const status = normalizeStatus(record.status);
        const buttons = [];

        if (status === 'matched') {
            buttons.push({
                label: 'Approve for Payment',
                action: 'approve_payment',
                className: 'btn-action btn-action-primary',
            });
        } else if (status === 'partial match' || status === 'mismatch') {
            buttons.push({
                label: 'Raise Dispute',
                action: 'raise_dispute',
                className: 'btn-action btn-action-warn',
            });
            buttons.push({
                label: 'Request Credit Note',
                action: 'request_credit_note',
                className: 'btn-action btn-action-outline',
            });
        } else {
            buttons.push({
                label: 'Send Reminder',
                action: 'send_reminder',
                className: 'btn-action btn-action-outline',
            });
        }

        summaryActions.innerHTML = buttons
            .map((btn) => `<button type="button" class="${btn.className}" data-action="${btn.action}">${btn.label}</button>`)
            .join('');

        summaryActions.querySelectorAll('button[data-action]').forEach((button) => {
            button.addEventListener('click', () => submitMatchAction(record, button.dataset.action));
        });
    }

    function setSortLabel() {
        if (sortLabel) {
            sortLabel.textContent = sortModes[activeSortIndex].label;
        }
    }

    function applySort(records) {
        const sorted = [...records];
        sorted.sort(sortModes[activeSortIndex].compare);
        return sorted;
    }

    function applyFilters() {
        const searchVal = (searchInput?.value || '').toLowerCase().trim();
        const supplierVal = supplierSelect?.value || 'All Suppliers';
        const warehouseVal = filterWarehouse?.value || 'All Warehouses';
        const fromDate = filterDateFrom?.value ? new Date(filterDateFrom.value + 'T00:00:00') : null;
        const toDate = filterDateTo?.value ? new Date(filterDateTo.value + 'T23:59:59') : null;

        currentFilteredRecords = allRecords.filter((item) => {
            if (activeStatus !== 'All' && normalizeStatus(item.status) !== normalizeStatus(activeStatus)) {
                return false;
            }

            if (supplierVal !== 'All Suppliers' && item.supplier !== supplierVal) {
                return false;
            }

            if (warehouseVal !== 'All Warehouses' && (item.warehouse || '') !== warehouseVal) {
                return false;
            }

            if (fromDate || toDate) {
                const rowDate = parseDisplayDate(item.po_date);
                if (!rowDate) {
                    return false;
                }
                if (fromDate && rowDate < fromDate) {
                    return false;
                }
                if (toDate && rowDate > toDate) {
                    return false;
                }
            }

            if (searchVal) {
                const matchSearch =
                    (item.po_number || '').toLowerCase().includes(searchVal) ||
                    (item.supplier || '').toLowerCase().includes(searchVal) ||
                    (item.commodity || '').toLowerCase().includes(searchVal) ||
                    (item.grn_number || '').toLowerCase().includes(searchVal) ||
                    (item.invoice_number || '').toLowerCase().includes(searchVal);

                if (!matchSearch) {
                    return false;
                }
            }

            return true;
        });

        currentFilteredRecords = applySort(currentFilteredRecords);
        renderTable();
    }

    function renderTable() {
        if (!recordsTbody) {
            return;
        }

        recordsTbody.innerHTML = '';

        if (currentFilteredRecords.length === 0) {
            recordsTbody.innerHTML = `
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        No matching records found
                    </td>
                </tr>
            `;
            if (recordsCountEl) recordsCountEl.textContent = '0 records found';
            if (showingCountEl) showingCountEl.textContent = '0';
            return;
        }

        if (recordsCountEl) recordsCountEl.textContent = `${currentFilteredRecords.length} records found`;
        if (showingCountEl) showingCountEl.textContent = String(currentFilteredRecords.length);

        let hasSelected = false;

        currentFilteredRecords.forEach((record) => {
            const key = getRowKey(record);
            const isSelected = selectedRecordKey === key;
            if (isSelected) {
                hasSelected = true;
            }

            const tr = document.createElement('tr');
            tr.className = isSelected ? 'selected' : '';
            tr.setAttribute('data-key', key);

            const poAmtFormatted = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(record.po_amount || 0);
            const invAmtFormatted = (record.invoice_amount || 0) > 0
                ? new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(record.invoice_amount)
                : '<span style="color:#9ca3af;font-style:italic;">—</span>';

            let varianceHtml = '<span style="color:#9ca3af;">—</span>';
            if ((record.variance || 0) > 0) {
                varianceHtml = `<span class="variance-mismatch">+${new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(record.variance)}</span>`;
            } else if ((record.variance || 0) < 0) {
                varianceHtml = `<span class="variance-partial">-${new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(Math.abs(record.variance))}</span>`;
            }

            tr.innerHTML = `
                <td class="col-po">
                    ${record.po_number}
                    <span class="sub-info">${record.po_date || ''}</span>
                </td>
                <td class="col-supplier">
                    ${record.supplier}
                    <span class="sub-info">${record.commodity || ''}</span>
                </td>
                <td>
                    ${record.grn_number ? `${record.grn_number}<span class="sub-info">${record.grn_date || ''}</span>` : '<span style="color:#9ca3af;font-style:italic;">—</span>'}
                </td>
                <td>
                    ${record.invoice_number ? `${record.invoice_number}<span class="sub-info">${record.invoice_date || ''}</span>` : '<span style="color:#9ca3af;font-style:italic;">—</span>'}
                </td>
                <td class="col-amount">${poAmtFormatted}</td>
                <td class="col-amount">${invAmtFormatted}</td>
                <td class="col-variance">${varianceHtml}</td>
                <td>${renderStatusBadge(record.status)}</td>
                <td class="col-action"><i data-lucide="eye" style="width:16px;height:16px;"></i></td>
            `;

            recordsTbody.appendChild(tr);
        });

        lucide.createIcons();

        if (!hasSelected && currentFilteredRecords.length > 0) {
            const firstRecord = currentFilteredRecords[0];
            selectedRecordKey = getRowKey(firstRecord);
            const firstRow = recordsTbody.querySelector('tr[data-key]');
            if (firstRow) {
                firstRow.classList.add('selected');
            }
            updateSummaryPanel(firstRecord);
        } else if (currentFilteredRecords.length > 0) {
            const selected = currentFilteredRecords.find((record) => getRowKey(record) === selectedRecordKey) || currentFilteredRecords[0];
            updateSummaryPanel(selected);
        }
    }

    function updateSummaryPanel(record) {
        if (!summaryPanel || !summaryPoNum) {
            return;
        }

        summaryPanel.style.display = 'flex';
        summaryPoNum.textContent = record.po_number || '';

        if (summaryStatusBadge) {
            summaryStatusBadge.innerHTML = renderStatusBadge(record.status);
        }

        if (summarySupplierInitials) summarySupplierInitials.textContent = record.supplier_initials || '??';
        if (summarySupplierName) summarySupplierName.textContent = record.supplier || '';
        if (summarySupplierCommodity) summarySupplierCommodity.textContent = record.commodity || '';
        if (summaryPaymentTerms) summaryPaymentTerms.textContent = record.payment_terms || 'N/A';
        if (summaryWarehouse) summaryWarehouse.textContent = record.warehouse || 'N/A';

        if (summaryDocPoId) summaryDocPoId.textContent = record.po_number || '';
        if (summaryDocPoDate) summaryDocPoDate.textContent = record.po_date || '';

        if (summaryDocGrnContainer && summaryDocGrnId && summaryDocGrnDate) {
            if (record.grn_number) {
                summaryDocGrnContainer.style.opacity = '1';
                summaryDocGrnId.textContent = record.grn_number;
                summaryDocGrnDate.textContent = record.grn_date || '';
                summaryDocGrnDate.className = 'doc-date date-grn';
            } else {
                summaryDocGrnContainer.style.opacity = '0.6';
                summaryDocGrnId.textContent = 'Not Received';
                summaryDocGrnDate.textContent = 'Pending';
                summaryDocGrnDate.className = 'doc-date date-missing';
            }
        }

        if (summaryDocInvoiceContainer && summaryDocInvoiceId && summaryDocInvoiceDate) {
            if (record.invoice_number) {
                summaryDocInvoiceContainer.style.opacity = '1';
                summaryDocInvoiceId.textContent = record.invoice_number;
                summaryDocInvoiceDate.textContent = record.invoice_date || '';
                summaryDocInvoiceDate.className = 'doc-date date-inv';
            } else {
                summaryDocInvoiceContainer.style.opacity = '0.6';
                summaryDocInvoiceId.textContent = 'Not Invoiced';
                summaryDocInvoiceDate.textContent = 'Pending';
                summaryDocInvoiceDate.className = 'doc-date date-missing';
            }
        }

        const formatter = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
        if (summaryReconPoVal) summaryReconPoVal.textContent = formatter.format(record.po_amount || 0);

        if (summaryReconGrnVal && summaryReconGrnProgress) {
            if (record.grn_number) {
                const grnVal = (record.po_amount || 0) + ((record.variance || 0) < 0 ? (record.variance || 0) : 0);
                summaryReconGrnVal.textContent = formatter.format(grnVal);
                summaryReconGrnProgress.style.width = (record.variance || 0) < 0 ? '90%' : '100%';
            } else {
                summaryReconGrnVal.textContent = '$0.00';
                summaryReconGrnProgress.style.width = '0%';
            }
        }

        if (summaryReconInvVal && summaryReconInvProgress) {
            summaryReconInvVal.textContent = formatter.format(record.invoice_amount || 0);
            if ((record.invoice_amount || 0) > 0) {
                summaryReconInvProgress.style.width = (record.variance || 0) < 0 ? '90%' : '100%';
            } else {
                summaryReconInvProgress.style.width = '0%';
            }
        }

        if (summaryReconAlert && summaryReconAlertText) {
            summaryReconAlert.className = 'recon-alert';
            let alertIcon = 'check';
            if ((record.variance || 0) > 0) {
                summaryReconAlert.classList.add('alert-variance');
                summaryReconAlertText.textContent = `Variance of +${formatter.format(record.variance)} detected`;
                alertIcon = 'alert-triangle';
            } else if ((record.variance || 0) < 0) {
                summaryReconAlert.classList.add('alert-variance');
                summaryReconAlertText.textContent = `Variance of -${formatter.format(Math.abs(record.variance))} detected`;
                alertIcon = 'alert-triangle';
            } else {
                summaryReconAlert.classList.add('alert-reconciled');
                summaryReconAlertText.textContent = 'Amounts fully reconciled';
            }
            const icon = summaryReconAlert.querySelector('i');
            if (icon) {
                icon.setAttribute('data-lucide', alertIcon);
            }
        }

        if (summaryPaymentDue) {
            if (record.invoice_date) {
                const invDate = parseDisplayDate(record.invoice_date);
                if (invDate) {
                    invDate.setDate(invDate.getDate() + 30);
                    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    summaryPaymentDue.textContent = `${invDate.getDate()} ${monthNames[invDate.getMonth()]} ${invDate.getFullYear()}`;
                } else {
                    summaryPaymentDue.textContent = 'Pending Documents';
                }
            } else {
                summaryPaymentDue.textContent = 'Pending Documents';
            }
        }

        renderSummaryActions(record);
        lucide.createIcons();
    }

    if (searchInput) searchInput.addEventListener('input', applyFilters);
    if (supplierSelect) supplierSelect.addEventListener('change', applyFilters);
    if (filterDateFrom) filterDateFrom.addEventListener('change', applyFilters);
    if (filterDateTo) filterDateTo.addEventListener('change', applyFilters);
    if (filterWarehouse) filterWarehouse.addEventListener('change', applyFilters);

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            tabButtons.forEach((tab) => tab.classList.remove('active'));
            btn.classList.add('active');
            activeStatus = btn.getAttribute('data-status') || 'All';
            applyFilters();
        });
    });

    if (closeSummaryBtn) {
        closeSummaryBtn.addEventListener('click', () => {
            if (summaryPanel) {
                summaryPanel.style.display = 'none';
            }
        });
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (supplierSelect) supplierSelect.value = 'All Suppliers';
            if (filterDateFrom) filterDateFrom.value = '';
            if (filterDateTo) filterDateTo.value = '';
            if (filterWarehouse) filterWarehouse.value = 'All Warehouses';
            if (extraFilters) extraFilters.classList.remove('is-open');

            activeSortIndex = 0;
            setSortLabel();

            activeStatus = 'All';
            tabButtons.forEach((btn) => {
                if (btn.getAttribute('data-status') === 'All') {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            applyFilters();
        });
    }

    if (sortBtn) {
        sortBtn.addEventListener('click', () => {
            activeSortIndex = (activeSortIndex + 1) % sortModes.length;
            setSortLabel();
            applyFilters();
        });
    }

    if (moreFiltersBtn && extraFilters) {
        moreFiltersBtn.addEventListener('click', () => {
            extraFilters.classList.toggle('is-open');
            lucide.createIcons();
        });
    }

    if (clearExtraFilters) {
        clearExtraFilters.addEventListener('click', () => {
            if (filterDateFrom) filterDateFrom.value = '';
            if (filterDateTo) filterDateTo.value = '';
            if (filterWarehouse) filterWarehouse.value = 'All Warehouses';
            applyFilters();
        });
    }

    if (recordsTbody) {
        recordsTbody.addEventListener('click', (event) => {
            const row = event.target.closest('tr[data-key]');
            if (!row) {
                return;
            }

            document.querySelectorAll('#records-tbody tr').forEach((tr) => tr.classList.remove('selected'));
            row.classList.add('selected');

            selectedRecordKey = row.getAttribute('data-key') || '';
            const record = currentFilteredRecords.find((item) => getRowKey(item) === selectedRecordKey)
                || allRecords.find((item) => getRowKey(item) === selectedRecordKey);
            if (record) {
                updateSummaryPanel(record);
            }
        });
    }

    setSortLabel();
    applyFilters();
    lucide.createIcons();
</script>
@endsection
