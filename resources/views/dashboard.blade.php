<!DOCTYPE html>
<html>

<head>
    <title>ERP Dashboard</title>
</head>

<body>
    <h1>ERP Starter Dashboard</h1>
    <h2>Daftar Produk</h2>
    <ul>
        @foreach ($products as $product)
            <li>
                {{ $product['name'] }} - Stock: {{ $product['stock'] }}
            </li>
        @endforeach
    </ul>
    <h2>Daftar Transaksi</h2>
    <ul>
        @foreach ($transaction as $trans)
            <li>
                Invoice: {{ $trans['invoice'] }}, Customer: {{ $trans['customer'] }}, Total: {{ $trans['total'] }}
            </li>
        @endforeach
    </ul>
    <h2>Daftar Customers</h2>
    <ul>
        @foreach ($customers as $customer)
            <li>
                {{ $customer['name'] }} - City: {{ $customer['city'] }}
            </li>
        @endforeach
    </ul>
</body>

</html>
