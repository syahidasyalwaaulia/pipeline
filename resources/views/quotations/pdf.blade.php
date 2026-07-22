<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Quotation {{ $quotation->quotation_number }}</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Arial', sans-serif;
      font-size: 12px;
      line-height: 1.5;
      color: #333;
      padding: 30px;
    }
    .clearfix::after {
      content: "";
      clear: both;
      display: table;
    }
    .header {
      width: 100%;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e5e7eb;
    }
    .company-header {
      float: left;
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .company-logo {
      width: 60px;
      height: auto;
    }
    .company-name {
      font-size: 18px;
      font-weight: bold;
      color: #111;
      margin-bottom: 4px;
    }
    .company-tagline {
      font-size: 11px;
      color: #6b7280;
    }
    .quotation-header-right {
      float: right;
      text-align: right;
    }
    .quotation-title {
      font-size: 24px;
      font-weight: 700;
      color: #6366f1;
      margin-bottom: 6px;
    }
    .quotation-meta {
      font-size: 11px;
      color: #4b5563;
    }
    .quotation-meta div {
      margin-bottom: 2px;
    }
    .info-section {
      width: 100%;
      margin-bottom: 25px;
    }
    .info-column {
      width: 48%;
    }
    .info-left {
      float: left;
    }
    .info-right {
      float: right;
    }
    .info-column-title {
      font-weight: 700;
      font-size: 13px;
      color: #111;
      margin-bottom: 12px;
      padding-bottom: 6px;
      border-bottom: 1px solid #e5e7eb;
    }
    .info-row {
      margin-bottom: 6px;
    }
    .info-label {
      display: inline-block;
      width: 100px;
      font-weight: 600;
      color: #4b5563;
    }
    .info-value {
      color: #111;
    }
    .items-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 25px;
    }
    .items-table th {
      background-color: #6366f1;
      color: white;
      padding: 10px 8px;
      text-align: left;
      font-weight: 700;
      font-size: 11px;
      border: 1px solid #4f46e5;
    }
    .items-table td {
      padding: 10px 8px;
      border: 1px solid #e5e7eb;
      vertical-align: top;
    }
    .text-right {
      text-align: right;
    }
    .summary-wrapper {
      width: 100%;
      text-align: right;
    }
    .summary {
      display: inline-block;
      width: 400px;
      border: 1px solid #e5e7eb;
      border-radius: 4px;
      padding: 15px;
      text-align: left;
    }
    .summary-line {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      font-size: 12px;
    }
    .summary-line:last-child {
      margin-bottom: 0;
      padding-top: 8px;
      border-top: 1px solid #e5e7eb;
      font-weight: 700;
      font-size: 14px;
      color: #6366f1;
    }
    .summary-label {
      font-weight: 500;
    }
    .remarks {
      margin-top: 30px;
      border-top: 1px solid #e5e7eb;
      padding-top: 15px;
    }
    .remarks-title {
      font-weight: 700;
      margin-bottom: 8px;
      font-size: 13px;
      color: #111;
    }
  </style>
</head>
<body>
  <div class="header clearfix">
    <div class="company-header">
      <img src="{{ $logoPath }}" alt="LFC Logo" class="company-logo">
      <div>
        <div class="company-name">PT LFC Teknologi Indonesia</div>
        <div class="company-tagline">Making Solutions Work</div>
      </div>
    </div>
    <div class="quotation-header-right">
      <div class="quotation-title">QUOTATION</div>
      <div class="quotation-meta">
        <div>No.: <strong>{{ $quotation->quotation_number }}</strong></div>
        <div>Date: <strong>{{ $quotation->created_at->format('d F Y') }}</strong></div>
        <div>Valid Until: <strong>{{ $quotation->valid_until->format('d F Y') }}</strong></div>
      </div>
    </div>
  </div>

  <div class="info-section clearfix">
    <div class="info-column info-left">
      <div class="info-column-title">Customer Information</div>
      <div class="info-row">
        <span class="info-label">Company:</span>
        <span class="info-value">{{ $quotation->customer->company_name }}</span>
      </div>
      <div class="info-row">
        <span class="info-label">PIC:</span>
        <span class="info-value">{{ $quotation->customer->pic_name }}</span>
      </div>
      <div class="info-row">
        <span class="info-label">Email:</span>
        <span class="info-value">{{ $quotation->customer->email }}</span>
      </div>
      @if($quotation->customer->phone)
        <div class="info-row">
          <span class="info-label">Phone:</span>
          <span class="info-value">{{ $quotation->customer->phone }}</span>
        </div>
      @endif
      @if($quotation->customer->address)
        <div class="info-row">
          <span class="info-label">Address:</span>
          <span class="info-value">{{ $quotation->customer->address }}</span>
        </div>
      @endif
    </div>
    <div class="info-column info-right">
      <div class="info-column-title">Quotation Details</div>
      <div class="info-row">
        <span class="info-label">Payment Term:</span>
        <span class="info-value">{{ $quotation->payment_term }}</span>
      </div>
      <div class="info-row">
        <span class="info-label">Delivery Estimate:</span>
        <span class="info-value">{{ $quotation->delivery_estimate }}</span>
      </div>
      @if($quotation->lead)
        <div class="info-row">
          <span class="info-label">Related Lead:</span>
          <span class="info-value">#{{ $quotation->lead->id }}</span>
        </div>
      @endif
    </div>
  </div>

  <table class="items-table">
    <thead>
      <tr>
        <th style="width: 20%;">Product</th>
        <th style="width: 30%;">Description</th>
        <th style="width: 8%;" class="text-right">Qty</th>
        <th style="width: 15%;" class="text-right">Unit Price</th>
        <th style="width: 12%;" class="text-right">Discount</th>
        <th style="width: 15%;" class="text-right">Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($quotation->items as $item)
        <tr>
          <td>{{ $item->product_name }}</td>
          <td>{{ $item->description }}</td>
          <td class="text-right">{{ $item->qty }}</td>
          <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
          <td class="text-right">
            @php
              $discountPercent = ($item->unit_price > 0 && $item->qty > 0) ? round(($item->discount / ($item->unit_price * $item->qty)) * 100) : 0;
            @endphp
            @if($discountPercent > 0)
              {{ $discountPercent }}%<br>
            @endif
            Rp {{ number_format($item->discount, 0, ',', '.') }}
          </td>
          <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="summary-wrapper">
    <div class="summary">
      <div class="summary-line">
        <span class="summary-label">Subtotal:</span>
        <span>Rp {{ number_format($quotation->subtotal, 0, ',', '.') }}</span>
      </div>
      <div class="summary-line">
        <span class="summary-label">Discount:</span>
        <span>- Rp {{ number_format($quotation->discount_total, 0, ',', '.') }}</span>
      </div>
      <div class="summary-line">
        <span class="summary-label">Tax ({{ $quotation->tax_total }}%):</span>
        <span>Rp {{ number_format(($quotation->subtotal - $quotation->discount_total) * ($quotation->tax_total / 100), 0, ',', '.') }}</span>
      </div>
      <div class="summary-line">
        <span>Grand Total:</span>
        <span>Rp {{ number_format($quotation->grand_total, 0, ',', '.') }}</span>
      </div>
    </div>
  </div>

  @if($quotation->remarks)
    <div class="remarks">
      <div class="remarks-title">Remarks</div>
      <p>{{ $quotation->remarks }}</p>
    </div>
  @endif
</body>
</html>
