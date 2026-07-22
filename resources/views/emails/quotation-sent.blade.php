<!DOCTYPE html>
<html>
<head>
    <title>Quotation {{ $quotation->quotation_number }}</title>
</head>
<body>
    <h1>Quotation {{ $quotation->quotation_number }}</h1>
    <p>Dear {{ $quotation->customer->pic_name }},</p>
    <p>Please find attached the quotation for your review.</p>
    <p>Quotation Details:</p>
    <ul>
        <li>Quotation Number: {{ $quotation->quotation_number }}</li>
        <li>Valid Until: {{ $quotation->valid_until->format('d M Y') }}</li>
        <li>Total: Rp {{ number_format($quotation->grand_total, 0, ',', '.') }}</li>
    </ul>
    <p>Thank you!</p>
</body>
</html>
