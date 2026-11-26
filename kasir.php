<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>sistem kasir</title>
</head>

<body>

<h2>form transaksi</h2>

<form action="" method="post">

<label>nama pelanggan</label><br>
<input type="text" name="nama_pelanggan" required><br>

<label>harga barang</label><br>
<input type="number" name="harga_barang" required><br>

<label>jumlah barang</label><br>
<input type="number" name="jumlah_barang" required><br><br>

<input type="submit" value="simpan transaksi" name="proses">

</form>

<?php

if(isset($_POST['proses'])){

$nama_pelanggan = $_POST['nama_pelanggan'];
$harga_barang = $_POST['harga_barang'];
$jumlah_barang = $_POST['jumlah_barang'];

$total = $harga_barang * $jumlah_barang;

if($total >= 500000){
$diskon = $total * 0.2;
}
else if($total >= 200000){
$diskon = $total * 0.1;
}
else{
$diskon = 0;
}

$status = "berhasil";

echo "<br>transaksi disimpan<br>";
echo "nama pelanggan: $nama_pelanggan <br>";
echo "harga barang: $harga_barang <br>";
echo "jumlah barang: $jumlah_barang <br>";
echo "total harga: rp $total <br>";
echo "diskon: rp $diskon <br>";
echo "status: $status <br>";

}

?>

</body>
</html>