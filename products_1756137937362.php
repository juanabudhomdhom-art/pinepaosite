<?php include 'includes/header.php'; ?>

<section class="products py-5">
    <div class="container">
        <h2 class="text-center mb-5">Produk Pinepao</h2>
        <div class="row">
            <?php
            include 'includes/db.php';
            $sql = "SELECT * FROM produk";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="col-md-4 mb-4">';
                    echo '  <div class="card product-card h-100">';
                    echo '    <img src="assets/images/' . $row['gambar'] . '" class="card-img-top" alt="' . $row['nama'] . '">';
                    echo '    <div class="card-body">';
                    echo '      <h5 class="card-title">' . $row['nama'] . '</h5>';
                    echo '      <p class="card-text">' . $row['deskripsi'] . '</p>';
                    echo '      <p class="price">Rp ' . number_format($row['harga'], 0, ',', '.') . '</p>';
                    echo '    </div>';
                    echo '    <div class="card-footer">';
                    echo '      <a href="https://wa.me/62123456789?text=Saya%20ingin%20memesan%20' . urlencode($row['nama']) . '" class="btn btn-success w-100" target="_blank"><i class="fab fa-whatsapp me-2"></i>Pesan via WhatsApp</a>';
                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo '<p class="text-center">Tidak ada produk</p>';
            }
            $conn->close();
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>