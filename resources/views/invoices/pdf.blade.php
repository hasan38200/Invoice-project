<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        .invoice-box {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 4px rgba(0,0,0,0.05);
            page-break-after: always;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #007BFF;
            font-size: 28px;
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
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }
        table th {
            background: #007BFF;
            color: #fff;
            font-size: 13px;
            text-transform: uppercase;
        }
        .item-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
        .total-row td {
            font-weight: bold;
            font-size: 15px;
            border-top: 2px solid #007BFF;
            text-align: right;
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
    @php
        $items = is_array($invoice->items) ? $invoice->items : json_decode($invoice->items, true);
        $grandTotal = 0;
        $chunks = array_chunk($items, 6);
    @endphp

    @foreach($chunks as $chunkIndex => $chunk)
    <div class="invoice-box">
        <div class="header">
            <div>
                <h2>Invoice</h2>
                <p>#{{ $invoice->id }}</p>
            </div>
            <div class="company-info">
                <strong>ABC Corporation</strong><br>
                123 Business Street, New York, NY 10001<br>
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
                    <th style="width: 35%;">Item</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 15%;">Price ($)</th>
                    <th style="width: 15%;">Image</th>
                    <th style="width: 15%;">Total ($)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chunk as $item)
                    @php 
                        $lineTotal = $item['quantity'] * $item['price']; 
                        $grandTotal += $lineTotal;
                    @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>${{ number_format($item['price'], 2) }}</td>
                        <td>
                            @if(!empty($item['image']))
                                <img src="{{ public_path('storage/uploads/' . basename($item['image'])) }}" class="item-image">
                            @else
                                N/A
                            @endif
                        </td>
                        <td>${{ number_format($lineTotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>

            @if($loop->last)
            <tfoot>
                <tr class="total-row">
                    <td colspan="4">Grand Total</td>
                    <td>${{ number_format($grandTotal, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p><strong>ABC Corporation</strong> | www.abccorp.com</p>
        </div>
    </div>
    @endforeach
</body>
</html>