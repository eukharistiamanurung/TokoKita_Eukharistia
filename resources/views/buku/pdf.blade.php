<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size:12px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid black;
        }

        th{
            background:#dddddd;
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

<h2>Laporan Data Buku</h2>

<table>

<thead>

<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Tahun</th>
    <th>Sinopsis</th>
</tr>

</thead>

<tbody>

@foreach($bukus as $buku)

<tr>

    <td>{{ $loop->iteration }}</td>
    <td>{{ $buku->judul }}</td>
    <td>{{ $buku->pengarang }}</td>
    <td>{{ $buku->tahun_terbit }}</td>
    <td>{{ $buku->sinopsis }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>