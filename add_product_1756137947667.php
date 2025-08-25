<?php
include '../includes/db.php';

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // Upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "../assets/images/".$gambar);

    mysqli_query($conn, "INSERT INTO produk (nama, deskripsi, harga, gambar) 
                         VALUES ('$nama','$deskripsi','$harga','$gambar')");

    header("Location: dashboard.php");
}
?>

<h2>Tambah Produk</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="nama" placeholder="Nama Produk" required><br>
  <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
  <input type="number" name="harga" placeholder="Harga" required><br>
  <input type="file" name="gambar" required><br>
  <button type="submit" name="submit">Simpan</button>
</form>
