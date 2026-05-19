<!DOCTYPE html>
<html>
<head>
    <title>Fruit Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .available {
            color: green;
        }
        .out-of-stock {
            color: red;
        }
    </style>
</head>
<body>

    <h2>Fruit Inventory Report</h2>
    <p>Generated on: {{ date('Y-m-d H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price / kg ($)</th>
                <th>Stock</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fruits as $fruit)
                <tr>
                    <td>{{ $fruit->id }}</td>
                    <td>{{ $fruit->name }}</td>
                    <td>{{ $fruit->category }}</td>
                    <td>{{ number_format($fruit->price_per_kg, 2) }}</td>
                    <td>{{ $fruit->stock_quantity }}</td>
                    <td class="{{ $fruit->availability ? 'available' : 'out-of-stock' }}">
                        {{ $fruit->availability ? 'Available' : 'Out of Stock' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No fruits available for this report.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
