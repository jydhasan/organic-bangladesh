<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #2e7d32;
        }
        .company-info h1 {
            color: #2e7d32;
            margin: 0;
            font-size: 28px;
        }
        .company-info p {
            margin: 5px 0;
            color: #666;
        }
        .invoice-info {
            text-align: right;
        }
        .invoice-info h2 {
            margin: 0;
            color: #2e7d32;
        }
        .customer-info {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .customer-info h3 {
            margin-top: 0;
            color: #2e7d32;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th {
            background: #2e7d32;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        .total-section {
            text-align: right;
            margin-bottom: 30px;
        }
        .total-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }
        .total-label {
            width: 150px;
            font-weight: bold;
        }
        .total-value {
            width: 150px;
            text-align: right;
        }
        .grand-total {
            font-size: 20px;
            color: #2e7d32;
            font-weight: bold;
            border-top: 2px solid #2e7d32;
            padding-top: 10px;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
        }
        .thank-you {
            text-align: center;
            margin: 30px 0;
            font-style: italic;
            color: #2e7d32;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <div class="company-info">
                <h1>Organic Bangladesh</h1>
                <p>Dhaka, Bangladesh</p>
                <p>Email: info@organicbangladesh.com</p>
                <p>Phone: +880 1XXX-XXXXXX</p>
            </div>
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <p><strong>Invoice #:</strong> {{ $order->order_number }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            </div>
        </div>
        
        <div class="customer-info">
            <h3>Bill To:</h3>
            <p><strong>{{ $order->shipping_fullname }}</strong></p>
            <p>{{ $order->shipping_address }}</p>
            <p>{{ $order->shipping_city }}</p>
            <p>Phone: {{ $order->shipping_phone }}</p>
            <p>Email: {{ $order->shipping_email }}</p>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>৳{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>৳{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal:</div>
                <div class="total-value">৳{{ number_format($order->grand_total, 2) }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">Shipping:</div>
                <div class="total-value">
                    ৳{{ $order->grand_total >= 1000 ? '0.00' : '100.00' }}
                </div>
            </div>
            <div class="total-row grand-total">
                <div class="total-label">Total:</div>
                <div class="total-value">
                    ৳{{ number_format($order->grand_total + ($order->grand_total >= 1000 ? 0 : 100), 2) }}
                </div>
            </div>
        </div>
        
        <div class="thank-you">
            Thank you for shopping with Organic Bangladesh!
        </div>
        
        <div class="footer">
            <p><strong>Organic Bangladesh</strong> - Your trusted source for organic products</p>
            <p>www.organicbangladesh.com | info@organicbangladesh.com | +880 1XXX-XXXXXX</p>
            <p>This is a computer-generated invoice. No signature required.</p>
        </div>
    </div>
</body>
</html>