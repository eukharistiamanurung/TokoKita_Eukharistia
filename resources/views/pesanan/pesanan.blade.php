<!DOCTYPE html>
<html>

<head>

    <title>Laporan Pesanan</title>

    <style>

        body{
            font-family: DejaVu Sans;
        }

        table{

            width:100%;

            border-collapse:collapse;

        }

        table,th,td{

            border:1px solid black;

        }

        th,td{

            padding:8px;

            text-align:center;

        }

        h2{

            text-align:center;

        }

    </style>

</head>

<body>

<h2>

LAPORAN DATA PESANAN

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Customer</th>

<th>Produk</th>

<th>Jumlah</th>

<th>Total</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($pesanans as $pesanan)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $pesanan->user->name }}</td>

<td>{{ $pesanan->produk->nama_produk }}</td>

<td>{{ $pesanan->jumlah }}</td>

<td>Rp {{ number_format($pesanan->total_harga,0,',','.') }}</td>

<td>{{ $pesanan->status }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>