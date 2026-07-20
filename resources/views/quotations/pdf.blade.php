<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Quotation - {{ $quotation->quotation_number }}</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: DejaVu Sans, sans-serif;
                font-size: 12px;
                color: #111827;
                line-height: 1.5;
            }
            .page {
                padding: 30px;
            }
            .header {
                width: 100%;
                margin-bottom: 30px;
                padding-bottom: 20px;
                border-bottom: 2px solid #4f46e5;
            }
            .header-table {
                width: 100%;
                border: none;
                border-collapse: collapse;
            }
            .header-table td {
                vertical-align: top;
                border: none;
                padding: 0;
            }
            .company-info {
                width: 50%;
            }
            .company-info-inner {
                display: table-cell;
                vertical-align: middle;
            }
            .logo {
                height: 60px;
                width: auto;
                display: inline-block;
                vertical-align: middle;
            }
            .company-text {
                display: inline-block;
                vertical-align: middle;
                margin-left: 16px;
            }
            .company-name {
                font-size: 18px;
                font-weight: 700;
                color: #1f2937;
            }
            .tagline {
                font-size: 12px;
                color: #6b7280;
            }
            .quotation-info {
                width: 50%;
                text-align: right;
            }
            .quotation-title {
                font-size: 22px;
                font-weight: 700;
                color: #4f46e5;
                margin-bottom: 10px;
                text-transform: uppercase;
            }
            .info-row {
                margin-bottom: 4px;
            }
            .info-label {
                font-weight: 600;
                color: #4b5563;
                display: inline-block;
                min-width: 90px;
            }
            .two-col-table {
                width: 100%;
                border: none;
                border-collapse: collapse;
                margin-bottom: 28px;
            }
            .two-col-table td {
                vertical-align: top;
                border: none;
                padding: 0;
            }
            .col-customer {
                width: 60%;
                padding-right: 20px;
            }
            .col-quotation {
                width: 40%;
            }
            .section-title {
                font-size: 14px;
                font-weight: 700;
                color: #1f2937;
                margin-bottom: 14px;
                padding-bottom: 6px;
                border-bottom: 1px solid #e5e7eb;
            }
            .detail-title {
                font-size: 14px;
                font-weight: 700;
                color: #1f2937;
                margin-bottom: 14px;
            }
            .detail-row {
                margin-bottom: 6px;
            }
            .table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 12px;
                margin-bottom: 24px;
            }
            .table th {
                background-color: #4f46e5;
                font-weight: 600;
                color: white;
                padding: 12px;
                text-align: left;
                border: 1px solid #4338ca;
            }
            .table td {
                padding: 12px;
                border: 1px solid #e5e7eb;
                vertical-align: top;
            }
            .text-right {
                text-align: right;
            }
            .text-center {
                text-align: center;
            }
            .totals {
                width: 48%;
                margin-left: auto;
                border-top: 2px solid #e5e7eb;
                padding-top: 14px;
            }
            .total-row {
                display: flex;
                justify-content: space-between;
                padding: 7px 0;
            }
            .total-row.grand {
                background: linear-gradient(90deg, #4f46e5, #4338ca);
                color: white;
                padding: 16px;
                margin-top: 12px;
                border-radius: 8px;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }
            .total-label {
                font-weight: 500;
            }
            .grand .total-label,
            .grand .total-value {
                font-size: 18px;
                font-weight: 700;
            }
            .remarks {
                margin-top: 36px;
                padding-top: 16px;
                border-top: 1px solid #e5e7eb;
            }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="header">
                <table class="header-table">
                    <tr>
                        <td class="company-info">
                            <img src="{{ public_path('images/logo-lfc.png') }}" alt="PT LFC Teknologi Indonesia" class="logo">
                            <div class="company-text">
                                <div class="company-name">PT LFC Teknologi Indonesia</div>
                                <div class="tagline">Making Solutions Work</div>
                            </div>
                        </td>
                        <td class="quotation-info">
                            <div class="quotation-title">Quotation</div>
                            <div class="info-row">
                                <span class="info-label">No.:</span> {{ $quotation->quotation_number }}
                            </div>
                            <div class="info-row">
                                <span class="info-label">Date:</span> {{ $quotation->created_at->format('d F Y') }}
                            </div>
                            <div class="info-row">
                                <span class="info-label">Valid Until:</span> {{ \Carbon\Carbon::parse($quotation->valid_until)->format('d F Y') }}
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <table class="two-col-table">
                <tr>
                    <td class="col-customer">
                        <div class="detail-title">Customer Information</div>
                        <div class="detail-row">
                            <span class="info-label">Company:</span> {{ $quotation->customer->company_name }}
                        </div>
                        <div class="detail-row">
                            <span class="info-label">PIC:</span> {{ $quotation->customer->pic_name }}
                        </div>
                        <div class="detail-row">
                            <span class="info-label">Email:</span> {{ $quotation->customer->email }}
                        </div>
                        @if ($quotation->customer->phone)
                        <div class="detail-row">
                            <span class="info-label">Phone:</span> {{ $quotation->customer->phone }}
                        </div>
                        @endif
                        @if ($quotation->customer->address)
                        <div class="detail-row">
                            <span class="info-label">Address:</span> {{ $quotation->customer->address }}
                        </div>
                        @endif
                    </td>
                    <td class="col-quotation">
                        <div class="detail-title">Quotation Details</div>
                        <div class="detail-row">
                            <span class="info-label">Payment Term:</span> {{ $quotation->payment_term }}
                        </div>
                        <div class="detail-row">
                            <span class="info-label">Delivery Estimate:</span> {{ $quotation->delivery_estimate }}
                        </div>
                        @if ($quotation->lead)
                        <div class="detail-row">
                            <span class="info-label">Related Lead:</span> #{{ $quotation->lead->id }}
                        </div>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="section">
                <div class="section-title">Items</div>
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 24%;">Product</th>
                            <th style="width: 30%;">Description</th>
                            <th style="width: 8%;" class="text-center">Qty</th>
                            <th style="width: 15%;" class="text-right">Unit Price</th>
                            <th style="width: 13%;" class="text-center">Discount</th>
                            <th style="width: 10%;" class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotation->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->description }}</td>
                            <td class="text-center">{{ $item->qty }}</td>
                            <td class="text-right">{{ 'Rp ' . number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="text-center">
                                {{ $item->discount_formatted }}<br>
                                <small>(Rp {{ number_format($item->discount_nominal, 0, ',', '.') }}</small>
                            </td>
                            <td class="text-right">{{ 'Rp ' . number_format($item->total, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="totals">
                    <div class="total-row">
                        <span class="total-label">Subtotal</span>
                        <span class="total-value">{{ 'Rp ' . number_format($quotation->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row">
                        <span class="total-label">Discount</span>
                        <span class="total-value">({{ 'Rp ' . number_format($quotation->discount_total, 0, ',', '.') }})</span>
                    </div>
                    <div class="total-row">
                        <span class="total-label">Tax ({{ $quotation->tax_formatted }})</span>
                        <span class="total-value">{{ 'Rp ' . number_format($quotation->tax_nominal, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row grand">
                        <span class="total-label">GRAND TOTAL</span>
                        <span class="total-value">{{ 'Rp ' . number_format($quotation->grand_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="remarks">
                <div class="section-title">Remarks</div>
                @if ($quotation->remarks)
                <div>{{ $quotation->remarks }}</div>
                @endif
                @if ($quotation->tax_total > 0)
                <div style="margin-top: 8px; font-style: italic;">Harga sudah termasuk PPN {{ (int)$quotation->tax_total }}%.</div>
                @endif
            </div>
        </div>
    </body>
</html>
