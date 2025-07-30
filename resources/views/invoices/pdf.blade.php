<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        .invoice-box {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            border: 1px solid #eee;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 30px;
            border-radius: 8px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #007BFF;
        }
        .company-info {
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        .details {
            margin-bottom: 20px;
        }
        .details p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #007BFF;
            color: #fff;
            text-transform: uppercase;
            font-size: 13px;
        }
        .total-row td {
            font-weight: bold;
            font-size: 15px;
            border-top: 2px solid #007BFF;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <!-- Header -->
        <div class="header">
            <div>
                <h2>Invoice</h2>
                <p>#{{ $invoice->id }}</p>
            </div>
            <div class="company-info">
                <strong>ABC Corporation</strong><br>
                123 Business Street<br>
                New York, NY 10001<br>
                Email: contact@abccorp.com<br>
                Phone: +1 (555) 123-4567
            </div>
        </div>

    
        <div class="details">
            <p><strong>Billed To:</strong> {{ $invoice->customer_name }}</p>
            <p><strong>Date:</strong> {{ $invoice->created_at->format('d M, Y') }}</p>
        </div>

      
        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">Item</th>
                    <th style="width: 20%;">Quantity</th>
                    <th style="width: 20%;">Price</th>
                    <th style="width: 20%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $items = is_array($invoice->items) ? $invoice->items : json_decode($invoice->items, true);
                    $grandTotal = 0;
                @endphp
                @foreach($items as $item)
                    @php $lineTotal = $item['quantity'] * $item['price']; $grandTotal += $lineTotal; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>${{ number_format($item['price'], 2) }}</td>
                        <td>${{ number_format($lineTotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">Grand Total</td>
                    <td>${{ number_format($grandTotal, 2) }}</td>
                </tr>
            </tfoot>
        </table>

   
        <div class="footer">
            <p>Thank you for your business!</p>
            <p><strong>ABC Corporation</strong> | www.abccorp.com</p>
        </div>
    </div>
</body>
</html>
