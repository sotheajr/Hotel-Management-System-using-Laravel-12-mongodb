<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Transaction Code</title>
</head>
<body>
    <h3>Hello {{ $customerName }},</h3>
    <p>Your payment has been successfully processed.</p>
    <p><strong>Invoice Number:</strong> {{ $invoiceNumber }}</p>
    <p><strong>Amount:</strong> {{ $amount }} {{ $currency }}</p>
    <p><strong>Transaction Code:</strong> {{ $transactionCode }}</p>
    <p>Thank you for your payment.</p>
</body>
</html>
