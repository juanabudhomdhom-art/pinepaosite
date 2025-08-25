<?php
require_once 'includes/header.php';
?>

<section class="about py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2>Tentang Pinepao</h2>
                <p class="lead">Cerita di Balik Kelezatan Bakpao Coklat Kami</p>
                <p>Pinepao didirikan pada tahun 2020 dengan misi sederhana: menciptakan bakpao isi coklat terlezat yang pernah ada. Berawal dari dapur rumah kecil, kami terus berinovasi dan menyempurnakan resep hingga menciptakan cita rasa yang sempurna.</p>
                <p>Kami hanya menggunakan bahan-bahan terbaik dalam setiap produk Pinepao. Coklat premium pilihan, tepung berkualitas tinggi, dan ragi alami menjadi rahasia kelembutan dan kelezatan bakpao kami.</p>
                <p>Hingga saat ini, Pinepao telah melayani ribuan pelanggan setia yang jatuh cinta pada kelezatan bakpao isi coklat kami. Setiap gigitan adalah pengalaman yang tak terlupakan!</p>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" 
                     alt="Tentang Pinepao" class="img-fluid rounded">
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="vision-mission p-3 bg-light rounded">
                    <h4><i class="fas fa-eye me-2"></i>Visi</h4>
                    <p>Menjadi produsen bakpao isi coklat terdepan yang dikenal dengan kualitas dan cita rasa terbaik di Indonesia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="vision-mission p-3 bg-light rounded">
                    <h4><i class="fas fa-bullseye me-2"></i>Misi</h4>
                    <p>Menghasilkan produk bakpao dengan kualitas terbaik, menggunakan bahan-bahan pilihan, dan memberikan pengalaman rasa yang memuaskan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="vision-mission p-3 bg-light rounded">
                    <h4><i class="fas fa-star me-2"></i>Nilai</h4>
                    <p>Kualitas, Inovasi, Kejujuran, dan Kepuasan Pelanggan adalah nilai-nilai yang kami pegang teguh.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
[file content end]

[file name]: products.php
[file content begin]
<?php
require_once 'includes/header.php';

// Get all products
$products = [];
$categories = [];
try {
    $stmt = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $catStmt = $pdo->query("SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category");
    $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    // Error handling
}
?>

<section class="products py-5">
    <div class="container">
        <h2 class="text-center mb-5">Produk Pinepao</h2>
        
        <!-- Category Filter -->
        <?php if (!empty($categories)): ?>
        <div class="row mb-4">
            <div class="col-12 text-center">
                <button class="btn btn-outline-primary me-2 mb-2 category-filter active" data-category="all">Semua</button>
                <?php foreach ($categories as $category): ?>
                    <button class="btn btn-outline-primary me-2 mb-2 category-filter" data-category="<?php echo htmlspecialchars($category); ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Products Grid -->
        <div class="row" id="products-container">
            <?php if (empty($products)): ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ada produk tersedia saat ini. Silakan kembali nanti.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-4 col-md-6 mb-4 product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                        <div class="card h-100 shadow-sm">
                            <div class="product-image-container">
                                <?php if ($product['image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                         class="card-img-top product-image" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-image d-flex align-items-center justify-content-center">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text text-muted small mb-1">
                                    <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($product['category']); ?>
                                </p>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-success mb-0"><?php echo formatCurrency($product['price']); ?></span>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <a href="<?php echo generateWhatsAppURL($product['name'], $product['price']); ?>" 
                                           target="_blank" class="btn btn-success">
                                            <i class="fab fa-whatsapp me-2"></i>Pesan via WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>