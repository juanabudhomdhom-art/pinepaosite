<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Hapus produk
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM produk WHERE id = $id";
    if($conn->query($sql)) {
        $message = "Produk berhasil dihapus!";
    } else {
        $error = "Gagal menghapus produk!";
    }
}

// Ambil data produk
$sql = "SELECT * FROM produk";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pinepao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <a href="dashboard.php" class="list-group-item list-group-item-action active">Dashboard</a>
                    <a href="add_product.php" class="list-group-item list-group-item-action">Tambah Produk</a>
                    <a href="../index.php" class="list-group-item list-group-item-action">Kembali ke Website</a>
                </div>
            </div>
            <div class="col-md-9">
                <h2>Daftar Produk</h2>
                
                <?php if(isset($message)): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '  <td>' . $row['id'] . '</td>';
                                echo '  <td>' . $row['nama'] . '</td>';
                                echo '  <td>Rp ' . number_format($row['harga'], 0, ',', '.') . '</td>';
                                echo '  <td><img src="../assets/images/' . $row['gambar'] . '" width="50"></td>';
                                echo '  <td>';
                                echo '    <a href="edit_product.php?id=' . $row['id'] . '" class="btn btn-sm btn-warning">Edit</a>';
                                echo '    <a href="dashboard.php?delete=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus?\')">Hapus</a>';
                                echo '  </td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="5" class="text-center">Tidak ada produk</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
