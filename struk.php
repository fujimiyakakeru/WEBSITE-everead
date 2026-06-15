<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            padding:30px;
        }

        .struk{
            max-width:500px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h1{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        td{
            padding:8px;
            border-bottom:1px solid #ddd;
        }

        .total{
            font-weight:bold;
            color:green;
        }

        .btn-home{
            text-align:center;
            margin-top:20px;
        }

        .btn-home a{
            text-decoration:none;
            background:#4CAF50;
            color:white;
            padding:10px 20px;
            border-radius:5px;
            display:inline-block;
        }

        .btn-home a:hover{
            background:#45a049;
        }
    </style>
</head>
<body>

<div class="struk">

<?php

$nama = $_POST['nama'];
$email = $_POST['email'];
$jumlah = $_POST['jumlah'];
$total = $_POST['total_asli'];

$harga = 0;
$namaBuku = "";

if($_POST['buku'] == 59000){
    $namaBuku = "Berani Bahagia";
    $harga = 59000;
}
elseif($_POST['buku'] == 79000){
    $namaBuku = "Growth Mindset";
    $harga = 79000;
}
else{
    $namaBuku = "The Psychology Of Money";
    $harga = 90000;
}

?>

<h1>STRUK PEMBELIAN</h1>

<table>
    <tr>
        <td>Nama Pembeli</td>
        <td><?= $nama ?></td>
    </tr>

    <tr>
        <td>Email</td>
        <td><?= $email ?></td>
    </tr>

    <tr>
        <td>Nama Buku</td>
        <td><?= $namaBuku ?></td>
    </tr>

    <tr>
        <td>Harga Buku</td>
        <td>Rp <?= number_format($harga,0,",",".") ?></td>
    </tr>

    <tr>
        <td>Jumlah Buku</td>
        <td><?= $jumlah ?></td>
    </tr>

    <tr class="total">
        <td>Total Bayar</td>
        <td>Rp <?= number_format($total,0,",",".") ?></td>
    </tr>
</table>

<div class="btn-home">
    <a href="index.html">Kembali ke Home</a>
</div>

</div>

</body>
</html>
