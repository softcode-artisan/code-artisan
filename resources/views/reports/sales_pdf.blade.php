<!DOCTYPE html>
<html>
<head>
    <title>Sales Report PDF</title>
    <style>
        /* Simple styles for PDF */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #333;
            padding: 5px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        .total-row {
            font-weight: bold;
            background: #ddd;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h2>Sales Report from {{ \Carbon\Carbon::parse($start_date)->format('F j, Y') }} to {{ \Carbon\Carbon::parse($end_date)->format('F j, Y') }}</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Created By</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalQty = 0;
                $totalSales = 0;
                $count = 1;
            @endphp

            @foreach ($sales as $sale)
                @foreach ($sale->items as $item)
                    @php
                        $totalQty += $item->quantity;
                        $totalSales += $item->subtotal;
                    @endphp
                    <tr>
                        <td>{{ $count++ }}</td>
                        <td>{{ $item->product->product ?? 'N/A' }}</td>
                        <td>{{ $item->product->category->category ?? 'N/A' }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->subtotal, 2) }}</td>
                        <td>{{ $sale->user->name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            @endforeach

            <tr class="total-row">
                <td colspan="4" style="text-align:right;">Total</td>
                <td>{{ $totalQty }}</td>
                <td>{{ number_format($totalSales, 2) }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
