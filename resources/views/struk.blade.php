{{-- resources/views/struk.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
            .struk-container {
                width: 80mm;
                margin: 0;
                box-shadow: none;
            }
        }

        body {
            background-color: #f5f5f5;
            font-family: 'Courier New', monospace;
        }

        .struk-container {
            width: 80mm;
            margin: 20px auto;
            background: white;
            padding: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .store-name {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
        }

        .store-address {
            font-size: 11px;
            text-align: center;
            line-height: 1.4;
            margin-bottom: 15px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .struk-info {
            font-size: 11px;
            margin-bottom: 10px;
        }

        .items-table {
            width: 100%;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .items-table td {
            padding: 3px 0;
        }

        .item-name {
            width: 50%;
        }

        .item-qty {
            width: 15%;
            text-align: center;
        }

        .item-price {
            width: 35%;
            text-align: right;
        }

        .total-section {
            font-size: 12px;
            margin-top: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
        }

        .total-row.main {
            font-weight: bold;
            font-size: 14px;
            margin: 5px 0;
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            margin-top: 15px;
            font-weight: bold;
        }

        .print-btn {
            margin: 20px auto;
            display: block;
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- Store Information -->
        <div class="store-name">{{ $store_name ?? 'TOKESHOPE' }}</div>
        <div class="store-address">
            {{ $store_address ?? 'Jl. Diponegoro No. 5,' }}<br>
            {{ $store_city ?? 'Sidomukti, Kec. Kraksaan, Kab.' }}<br>
            {{ $store_province ?? 'Probolinggo, Jawa Timur' }}
        </div>

        <div class="divider"></div>

        <!-- Struk Info -->
        <div class="struk-info">
            <div class="d-flex justify-content-between">
                <span>{{ $struk_number ?? 'MJ250121-015' }}</span>
                <span>{{ $struk_date ?? '2025-01-21' }}</span>
            </div>
            <div class="text-end">{{ $struk_time ?? '10:40' }}</div>
        </div>

        <div class="divider"></div>

        <!-- Items -->
        <table class="items-table">
            @foreach($items ?? [
                ['name' => 'Minuman', 'qty' => 7, 'price' => 21000],
                ['name' => 'Makanan', 'qty' => 3, 'price' => 38000]
            ] as $index => $item)
            <tr>
                <td class="item-name">{{ $index + 1 }}. {{ $item['name'] }}</td>
                <td class="item-qty">: {{ $item['qty'] }}</td>
                <td class="item-price">Rp {{ number_format($item['price'], 0, ',', '.') }},00</td>
            </tr>
            @endforeach
        </table>

        <!-- Subtotal -->
        <div class="total-row">
            <span>Sub Total</span>
            <span>: Rp {{ number_format($subtotal ?? 85000, 0, ',', '.') }},00</span>
        </div>

        <div class="divider"></div>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row main">
                <span>Total</span>
                <span>: Rp {{ number_format($total ?? 85000, 0, ',', '.') }},00</span>
            </div>
            
            <div class="total-row">
                <span>Bayar</span>
                <span>: Rp {{ number_format($payment ?? 90000, 0, ',', '.') }},00</span>
            </div>
            
            <div class="total-row">
                <span>Kembali</span>
                <span>: Rp {{ number_format($change ?? 5000, 0, ',', '.') }},00</span>
            </div>

            <div class="total-row">
                <span>Pembayaran</span>
                <span>: {{ $payment_method ?? 'Cash' }}</span>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Footer -->
        <div class="footer-text">Terima Kasih !</div>
    </div>

    <!-- Print Button -->
    <div class="text-center no-print">
        <button onclick="window.print()" class="btn btn-primary print-btn">
            Cetak Struk
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>