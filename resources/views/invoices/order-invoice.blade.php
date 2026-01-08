<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }
        .company-info {
            color: #666;
            font-size: 11px;
        }
        .invoice-title {
            text-align: right;
            margin-top: -40px;
        }
        .invoice-title h1 {
            font-size: 28px;
            color: #2563eb;
            margin-bottom: 5px;
        }
        .invoice-number {
            font-size: 14px;
            color: #666;
        }
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .info-column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .info-box h3 {
            font-size: 12px;
            color: #2563eb;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .info-box p {
            margin: 5px 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        thead {
            background: #2563eb;
            color: white;
        }
        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        tbody tr:hover {
            background: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals {
            float: right;
            width: 300px;
        }
        .totals table {
            margin-bottom: 0;
        }
        .totals td {
            border: none;
            padding: 8px 12px;
        }
        .totals .grand-total {
            background: #2563eb;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 11px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">🐟 Lampung Fresh Fish Supplier</div>
            <div class="company-info">
                Bandar Lampung, Indonesia<br>
                Email: info@lampungfish.com | Telp: +62 812-3456-7890
            </div>
            <div class="invoice-title">
                <h1>INVOICE</h1>
                <div class="invoice-number">#{{ $order->order_number }}</div>
                <div class="status-badge status-{{ $order->status }}">
                    {{ strtoupper($order->status) }}
                </div>
            </div>
        </div>

        <!-- Customer & Order Info -->
        <div class="info-section">
            <div class="info-column">
                <div class="info-box">
                    <h3>Kepada:</h3>
                    <p><strong>{{ $order->user->name }}</strong></p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>Telp: {{ $order->phone }}</p>
                    <p>Email: {{ $order->user->email }}</p>
                </div>
            </div>
            <div class="info-column" style="padding-left: 15px;">
                <div class="info-box">
                    <h3>Detail Pesanan:</h3>
                    <p>Tanggal: <strong>{{ $order->created_at->format('d F Y') }}</strong></p>
                    <p>Metode Pembayaran: <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong></p>
                    @if($order->payment && $order->payment->verified_at)
                        <p>Dibayar: <strong>{{ $order->payment->verified_at->format('d F Y H:i') }}</strong></p>
                    @endif
                    @if($order->notes)
                        <p>Catatan: {{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Items Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Produk</th>
                    <th class="text-center" style="width: 80px;">Qty</th>
                    <th class="text-right" style="width: 120px;">Harga</th>
                    <th class="text-right" style="width: 120px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->product->name }}</strong><br>
                        <small style="color: #666;">{{ $item->product->category->name ?? '' }}</small>
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <table>
                <tr>
                    <td><strong>Subtotal:</strong></td>
                    <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Ongkir:</strong></td>
                    <td class="text-right">Rp 0</td>
                </tr>
                <tr class="grand-total">
                    <td><strong>TOTAL:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Terima kasih atas kepercayaan Anda!</strong></p>
            <p>Invoice ini dibuat secara otomatis oleh sistem.</p>
            <p style="margin-top: 10px;">
                Jika ada pertanyaan, hubungi kami di:<br>
                WhatsApp: +62 812-3456-7890 | Email: info@lampungfish.com
            </p>
        </div>
    </div>
</body>
</html>
