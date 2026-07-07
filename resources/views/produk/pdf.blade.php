```php
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Produk</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2{
            text-align: center;
            margin-bottom: 5px;
        }

        p{
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td{
            border: 1px solid #000;
        }

        th{
            background-color: #f2f2f2;
            padding: 8px;
            text-align: center;
        }

        td{
            padding: 6px;
        }

        .text-center{
            text-align: center;
        }

        .text-right{
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PRODUK TOKOKITA</h2>

    <p>
        Tanggal Cetak :
        {{ date('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Produk</th>
                <th width="15%">Harga</th>
                <th width="10%">Stok</th>
                <th width="45%">Deskripsi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($data_produk as $produk)

            <tr>
                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $produk->nama_produk }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($produk->harga,0,',','.') }}
                </td>

                <td class="text-center">
                    {{ $produk->stok }}
                </td>

                <td>
                    {{ $produk->deskripsi }}
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center">
                    Tidak ada data produk
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

    <br><br>

    <table style="border:none;">
        <tr>
            <td style="border:none; text-align:right;">
                <p>
                    Dicetak oleh Sistem TokoKita
                </p>
            </td>
        </tr>
    </table>

</body>
</html>
```
