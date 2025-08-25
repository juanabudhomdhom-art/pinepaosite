<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'bakpao_db');
if ($conn->connect_error) die('Koneksi gagal');
// CRUD
if (isset($_POST['aksi'])) {
    if ($_POST['aksi'] == 'tambah') {
        $nama = $_POST['nama'];
        $desc = $_POST['deskripsi'];
        $harga = $_POST['harga'];
        $foto = $_POST['foto'];
        $stmt = $conn->prepare('INSERT INTO bakpao (nama, deskripsi, harga, foto) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssis', $nama, $desc, $harga, $foto);
        $stmt->execute();
    } elseif ($_POST['aksi'] == 'edit') {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $desc = $_POST['deskripsi'];
        $harga = $_POST['harga'];
        $foto = $_POST['foto'];
        $stmt = $conn->prepare('UPDATE bakpao SET nama=?, deskripsi=?, harga=?, foto=? WHERE id=?');
        $stmt->bind_param('ssisi', $nama, $desc, $harga, $foto, $id);
        $stmt->execute();
    } elseif ($_POST['aksi'] == 'hapus') {
        $id = $_POST['id'];
        $stmt = $conn->prepare('DELETE FROM bakpao WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
    header('Location: menu.php');
    exit;
}
$bakpao = $conn->query('SELECT * FROM bakpao ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Menu bakpao</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f9f9f9; font-family: 'Poppins', sans-serif; margin:0; }
        .container { max-width: 600px; margin: 0 auto; padding: 15px; }
        h2 { text-align: center; color: #e67e22; margin: 30px 0 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #34495e; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; }
        .btn { background: #e67e22; color: #fff; border: none; border-radius: 5px; padding: 10px 18px; font-weight: bold; cursor: pointer; margin-top: 8px; }
        .btn:hover { background: #d35400; }
        .table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .table th, .table td { border: 1px solid #eee; padding: 8px; text-align: left; }
        .table th { background: #f3f3f3; }
        .img-thumb { width: 60px; height: 40px; object-fit: cover; border-radius: 5px; }
        .aksi-btn { display: inline-block; margin-right: 5px; }
        .logout { display: block; text-align: center; margin: 25px 0 0; color: #e74c3c; text-decoration: none; font-weight: bold; }
        @media(max-width:480px){ .container{padding:5px;} .table th, .table td{font-size:0.95rem;} }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kelola Menu bakpao (Admin)</h2>
        <form method="post">
            <input type="hidden" name="aksi" value="tambah">
            <div class="form-group">
                <label>Nama bakpao</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" required>
            </div>
            <div class="form-group">
                <label>URL Foto bakpao</label>
                <input type="text" name="foto" required placeholder="https://images.unsplash.com/...">
            </div>
            <button type="submit" class="btn">Tambah Menu</button>
        </form>
        <table class="table">
            <tr><th>Foto</th><th>Nama</th><th>Deskripsi</th><th>Harga</th><th>Aksi</th></tr>
            <?php while($row = $bakpao->fetch_assoc()): ?>
            <tr>
                <td><img src="<?= htmlspecialchars($row['foto']) ?>" class="img-thumb"></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                <td>
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn aksi-btn" onclick="return confirm('Hapus menu ini?')">Hapus</button>
                    </form>
                    <button class="btn aksi-btn" onclick="editbakpao(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['nama'])) ?>', '<?= htmlspecialchars(addslashes($row['deskripsi'])) ?>', <?= $row['harga'] ?>, '<?= htmlspecialchars(addslashes($row['foto'])) ?>')">Edit</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="logout.php" class="logout">Logout Admin</a>
    </div>
    <script>
    function editbakpao(id, nama, deskripsi, harga, foto) {
        document.querySelector('input[name=aksi]').value = 'edit';
        document.querySelector('input[name=id]')?.remove();
        var idInput = document.createElement('input');
        idInput.type = 'hidden'; idInput.name = 'id'; idInput.value = id;
        document.querySelector('form').prepend(idInput);
        document.querySelector('input[name=nama]').value = nama;
        document.querySelector('textarea[name=deskripsi]').value = deskripsi;
        document.querySelector('input[name=harga]').value = harga;
        document.querySelector('input[name=foto]').value = foto;
        document.querySelector('button[type=submit]').textContent = 'Update Menu';
    }
    </script>
</body>
</html>
