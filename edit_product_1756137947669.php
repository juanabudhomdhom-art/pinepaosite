<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Get product data
$id = $_GET['id'];
$sql = "SELECT * FROM produk WHERE id = $id";
$result = $conn->query($sql);
$product = $result->fetch_assoc();

$message = '';
$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    
    // If new image is uploaded
    if(!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $target_dir = "../assets/images/";
        $target_file = $target_dir . basename($gambar);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            $error = "File bukan gambar.";
            $uploadOk = 0;
        }
        
        // Check file size
        if ($_FILES["gambar"]["size"] > 500000) {
            $error = "Maaf, file terlalu besar.";
            $uploadOk = 0;
        }
        
        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            $error = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan.";
            $uploadOk = 0;
        }
        
        if ($uploadOk == 1) {
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
            $sql = "UPDATE produk SET nama='$nama', deskripsi='$deskripsi', harga=$harga, gambar='$gambar' WHERE id=$id";
        }
    } else {
        $sql = "UPDATE produk SET nama='$nama', deskripsi='$deskripsi', harga=$harga WHERE id=$id";
    }
    
    if ($conn->query($sql)) {
        $message = "Produk berhasil diupdate!";
        // Refresh product data
        $result = $conn->query("SELECT * FROM produk WHERE id = $id");
        $product = $result->fetch_assoc();
    } else {
        $error = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Pinepao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-bread-slice me-2"></i>Admin Pinepao
            </a>
            <div class="navbar-nav ms-auto">
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <a href="dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
                    <a href="add_product.php" class="list-group-item list-group-item-action">Tambah Produk</a>
                    <a href="../index.php" class="list-group-item list-group-item-action">Kembali ke Website</a>
                </div>
            </div>
            <div class="col-md-9">
                <h2>Edit Produk</h2>
                
                <?php if(!empty($message)): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if(!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Produk</