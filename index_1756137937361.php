    <?php
// File: index.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Koneksi database dengan fallback
$conn = null;
$products = [];

try {
    // Coba koneksi MySQL
    $conn = new mysqli('localhost', 'root', '', 'pinepao');
    
    if ($conn->connect_error) {
        throw new Exception('Koneksi MySQL gagal');
    }
    
    // Query untuk mendapatkan produk
    $result = $conn->query('SELECT * FROM bakpao ORDER BY id DESC');
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
} catch (Exception $e) {
    // Fallback: data produk statis jika database tidak tersedia
    $products = [
        [
            'id' => 1,
            'nama' => 'Bakpao Coklat',
            'deskripsi' => 'Bakpao lembut dengan isian coklat lezat',
            'harga' => 12000,
            'kategori' => 'Classic',
            'foto' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'id' => 2,
            'nama' => 'bakpao Keju',
            'deskripsi' => 'bakpao dengan isian keju lumer yang gurih',
            'harga' => 15000,
            'kategori' => 'Premium',
            'foto' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'id' => 3,
            'nama' => 'Bakpao Kacang',
            'deskripsi' => 'Bakpao dengan isian kacang manis yang nikmat',
            'harga' => 13000,
            'kategori' => 'Classic',
            'foto' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'id' => 4,
            'nama' => 'bakpao Coklat Keju',
            'deskripsi' => 'Perpaduan coklat dan keju yang sempurna',
            'harga' => 16000,
            'kategori' => 'Premium',
            'foto' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'id' => 5,
            'nama' => 'bakpao Ayam',
            'deskripsi' => 'bakpao gurih dengan isian ayam spesial',
            'harga' => 14000,
            'kategori' => 'Savory',
            'foto' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'id' => 6,
            'nama' => 'bakpao Sayuran',
            'deskripsi' => 'bakpao sehat dengan isian sayuran segar',
            'harga' => 13000,
            'kategori' => 'Healthy',
            'foto' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80'
        ]
    ];
}

// Kategori produk
$categories = ['All', 'Classic', 'Premium', 'Savory', 'Healthy'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e67e22">
    <meta name="description" content="Pesan bakpao lezat dengan mudah di pinepao. Berbagai varian rasa tersedia untuk Anda.">
    <title>pinepao - Menu bakpao Lezat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e67e22;
            --primary-dark: #d35400;
            --secondary: #25D366;
            --secondary-dark: #128C7E;
            --danger: #e74c3c;
            --danger-dark: #c0392b;
            --text: #2c3e50;
            --text-light: #777;
            --bg-light: #f9f9f9;
            --shadow: 0 2px 10px rgba(0,0,0,0.07);
            --transition: all 0.3s ease;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body { 
            background: #fff; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            padding-bottom: 70px;
            min-height: 100vh;
            position: relative;
            color: var(--text);
        }
        
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 15px; 
        }
        
        /* Header Styles */
        header { 
            background: #fff; 
            box-shadow: var(--shadow); 
            padding: 15px 0; 
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .logo { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }
        
        .logo h1 { 
            color: var(--primary); 
            font-size: 1.5rem; 
            letter-spacing: 2px; 
            font-weight: 700; 
        }
        
        .logo-icon { 
            font-size: 2rem; 
            color: var(--primary); 
        }
        
        .main-nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }
        
        .main-nav a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: var(--transition);
        }
        
        .main-nav a:hover {
            color: var(--primary);
        }
        
        .nav-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary);
            cursor: pointer;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 80px 20px;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
        }
        
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
        }
        
        /* Category Filter */
        .category-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .category-btn {
            padding: 8px 20px;
            background: #f0f0f0;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }
        
        .category-btn.active, .category-btn:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Products Grid */
        .section-title { 
            text-align: center; 
            color: var(--text); 
            margin: 30px 0 20px; 
            font-size: 1.8rem; 
            font-weight: 600; 
        }
        
        .products-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 25px; 
            margin-bottom: 80px;
        }
        
        .product-card { 
            background: #fff; 
            border-radius: 16px; 
            box-shadow: 0 4px 18px rgba(0,0,0,0.09); 
            overflow: hidden; 
            display: flex; 
            flex-direction: column; 
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        
        .product-card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 8px 24px rgba(230,126,34,0.15); 
        }
        
        .product-image { 
            width: 100%; 
            height: 200px; 
            object-fit: cover; 
            border-bottom: 1px solid #f3f3f3; 
        }
        
        .product-info { 
            padding: 20px; 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
        }
        
        .product-category {
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        
        .product-title { 
            font-size: 1.2rem; 
            color: var(--text); 
            margin-bottom: 10px; 
            font-weight: 600; 
        }
        
        .product-desc { 
            font-size: 0.95rem; 
            color: var(--text-light); 
            margin-bottom: 15px; 
            line-height: 1.4;
            flex-grow: 1;
        }
        
        .product-price { 
            font-weight: bold; 
            color: var(--primary); 
            font-size: 1.2rem; 
            margin-bottom: 15px; 
        }
        
        .btn-add { 
            background: var(--secondary); 
            color: #fff; 
            border-radius: 8px; 
            padding: 12px 0; 
            text-align: center; 
            text-decoration: none; 
            font-weight: 500; 
            display: block; 
            margin-top: auto; 
            font-size: 1rem; 
            border: none; 
            cursor: pointer; 
            transition: var(--transition);
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-add:active { 
            transform: scale(0.98);
            background: var(--secondary-dark); 
        }
        
        /* Footer Styles */
        footer {
            background: #2c3e50;
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .footer-section h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .footer-section p {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-links a {
            color: white;
            font-size: 1.5rem;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Cart Styles (tetap sama) */
        .cart-btn { 
            position: fixed; 
            bottom: 25px; 
            right: 25px; 
            background: var(--secondary); 
            color: #fff; 
            border-radius: 50%; 
            width: 60px; 
            height: 60px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.7rem; 
            z-index: 99; 
            box-shadow: 0 4px 16px rgba(37,211,102,0.3); 
            text-decoration: none; 
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }
        
        .cart-btn:active { 
            background: var(--secondary-dark);
            transform: scale(0.95);
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: bold;
        }
        
        .cart-panel { 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: #fff; 
            box-shadow: 0 -2px 16px rgba(0,0,0,0.15); 
            border-radius: 20px 20px 0 0; 
            max-width: 600px; 
            margin: 0 auto; 
            z-index: 999; 
            display: none; 
            transform: translateY(100%);
            transition: transform 0.4s ease;
            max-height: 85vh;
            flex-direction: column;
        }
        
        .cart-panel.active {
            transform: translateY(0);
            display: flex;
        }
        
        .cart-header { 
            padding: 16px; 
            border-bottom: 1px solid #eee; 
            font-weight: 600; 
            color: var(--primary); 
            text-align: center; 
            position: relative;
        }
        
        .close-cart {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--text-light);
            cursor: pointer;
        }
        
        .cart-list { 
            max-height: 50vh; 
            overflow-y: auto; 
            padding: 0 16px; 
            flex: 1;
        }
        
        .cart-item { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 12px 0; 
            border-bottom: 1px solid #f3f3f3; 
        }
        
        .cart-item:last-child { 
            border-bottom: none; 
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name { 
            font-weight: 500; 
            color: var(--text); 
            margin-bottom: 4px;
        }
        
        .cart-item-price {
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: #f0f0f0;
            color: var(--text);
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .qty-btn:active {
            background: #e0e0e0;
        }
        
        .cart-item-qty { 
            color: var(--text); 
            margin: 0 5px; 
            font-weight: 600;
            min-width: 20px;
            text-align: center;
        }
        
        .cart-total { 
            padding: 16px; 
            font-weight: 600; 
            color: var(--primary); 
            text-align: right; 
            border-top: 1px solid #f3f3f3;
        }
        
        .cart-actions { 
            display: flex; 
            gap: 10px; 
            justify-content: center; 
            padding: 0 16px 20px; 
        }
        
        .btn-checkout { 
            background: var(--secondary); 
            color: #fff; 
            border: none; 
            border-radius: 30px; 
            padding: 12px 24px; 
            font-weight: 600; 
            cursor: pointer; 
            font-size: 1rem; 
            flex: 1;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
        }
        
        .btn-checkout:active { 
            background: var(--secondary-dark);
            transform: scale(0.98);
        }
        
        .btn-close { 
            background: var(--danger); 
            color: #fff; 
            border: none; 
            border-radius: 30px; 
            padding: 12px 24px; 
            font-weight: 600; 
            cursor: pointer; 
            font-size: 1rem; 
            flex: 1;
            transition: var(--transition);
            min-height: 44px;
        }
        
        .btn-close:active { 
            background: var(--danger-dark);
            transform: scale(0.98);
        }
        
        .empty-cart {
            text-align: center;
            color: var(--text-light);
            padding: 40px 20px;
        }
        
        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--secondary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                justify-content: center;
                margin-bottom: 15px;
            }
            
            .main-nav ul {
                flex-direction: column;
                gap: 10px;
            }
            
            .nav-toggle {
                display: block;
                position: absolute;
                top: 15px;
                right: 15px;
            }
            
            .main-nav {
                display: none;
                width: 100%;
            }
            
            .main-nav.active {
                display: block;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .social-links {
                justify-content: center;
            }
        }
        
        /* Animation for cart items */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .cart-item {
            animation: fadeIn 0.3s ease;
        }
        
        /* Loading animation for images */
        .product-image {
            background: #f0f0f0;
            position: relative;
            overflow: hidden;
        }
        
        .product-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .product-image.loaded::after {
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <i class="fas fa-bread-slice logo-icon"></i>
                <h1>pinepao</h1>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="#products">Produk</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </nav>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>
    
    <section class="hero">
        <div class="container">
            <h2>Selamat Datang di PinePao</h2>
            <p>Nikmati bakpao lezat dengan berbagai varian rasa yang dibuat dengan bahan-bahan pilihan</p>
            <a href="#products" class="btn-primary">Pesan Sekarang</a>
        </div>
    </section>
    
    <section id="products" class="container">
        <h2 class="section-title">Menu Bakpao Kami</h2>
        
        <div class="category-filter">
            <?php foreach ($categories as $category): ?>
                <button class="category-btn <?php echo $category === 'All' ? 'active' : ''; ?>" data-category="<?php echo strtolower($category); ?>">
                    <?php echo $category; ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <div class="products-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?php echo strtolower(isset($product['kategori']) ? $product['kategori'] : 'classic'); ?>">
                        <img 
                            src="<?= htmlspecialchars($product['foto']) ?>" 
                            alt="<?= htmlspecialchars($product['nama']) ?>" 
                            class="product-image"
                            loading="lazy"
                            onload="this.classList.add('loaded')"
                        >
                        <div class="product-info">
                            <div class="product-category"><?= htmlspecialchars(isset($product['kategori']) ? $product['kategori'] : 'bakpao') ?></div>
                            <h3 class="product-title"><?= htmlspecialchars($product['nama']) ?></h3>
                            <p class="product-desc"><?= htmlspecialchars($product['deskripsi']) ?></p>
                            <p class="product-price">Rp <?= number_format($product['harga'], 0, ',', '.') ?></p>
                            <button class="btn-add" onclick="addToCart('<?= htmlspecialchars($product['nama']) ?>', <?= $product['harga'] ?>, '<?= htmlspecialchars($product['foto']) ?>')">
                                <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <p>Tidak ada produk tersedia saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <section id="tentang" class="container">
        <h2 class="section-title">Tentang PinePao</h2>
        <p style="text-align:center; color:var(--text-light); max-width: 800px; margin: 0 auto;">
            pinepao adalah toko bakpao online yang menyediakan berbagai varian bakpao lezat, dibuat dengan bahan berkualitas dan resep keluarga. 
            Setiap bakpao kami dibuat dengan penuh cinta dan perhatian terhadap detail, memastikan Anda mendapatkan pengalaman kuliner yang terbaik.
        </p>
    </section>
    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>PinePao</h3>
                <p>Menyediakan bakpao lezat dengan berbagai pilihan rasa untuk memenuhi selera Anda.</p>
            </div>
            
            <div class="footer-section">
                <h3>Kontak Kami</h3>
                <p><i class="fas fa-phone"></i> 0857-9557-3451</p>
                <p><i class="fas fa-envelope"></i> pinepao@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Jl. Cibogo No. 123</p>
            </div>
            
            <div class="footer-section">
                <h3>Follow Kami</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> pinepao - All Rights Reserved</p>
        </div>
    </footer>
    
    <button class="cart-btn" onclick="toggleCart()" title="Keranjang" aria-label="Keranjang">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge" id="cartBadge">0</span>
    </button>
    
    <div class="cart-panel" id="cartPanel">
        <div class="swipe-handle"></div>
        <div class="cart-header">
            <button class="close-cart" onclick="closeCart()" aria-label="Tutup keranjang">
                <i class="fas fa-chevron-down"></i>
            </button>
            Keranjang Bakpao
        </div>
        <div class="cart-list" id="cartList">
            <div class="empty-cart">Keranjang kosong</div>
        </div>
        <div class="cart-total" id="cartTotal"></div>
        <div class="cart-actions">
            <button class="btn-checkout" onclick="checkoutCart()">
                <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
            </button>
            <button class="btn-close" onclick="clearCart()">Kosongkan</button>
        </div>
    </div>
    
    <div class="notification" id="notification">Produk ditambahkan ke keranjang!</div>
    
    <script>
    // Keranjang belanja
    let cart = [];
    let cartOpen = false;
    
    // Initialize from localStorage if available
    document.addEventListener('DOMContentLoaded', function() {
        const savedCart = localStorage.getItem('pinepaoCart');
        if (savedCart) {
            cart = JSON.parse(savedCart);
            updateCartBadge();
        }
        
        // Add touch swipe for cart panel
        const cartPanel = document.getElementById('cartPanel');
        let startY = 0;
        let initialY = 0;
        
        cartPanel.addEventListener('touchstart', function(e) {
            startY = e.touches[0].clientY;
            initialY = parseInt(getComputedStyle(cartPanel).getPropertyValue('transform').split(',')[5] || 0);
        }, { passive: true });
        
        cartPanel.addEventListener('touchmove', function(e) {
            if (!cartOpen) return;
            
            const currentY = e.touches[0].clientY;
            const diff = currentY - startY;
            
            if (diff > 0) {
                cartPanel.style.transform = `translateY(${diff}px)`;
            }
        }, { passive: true });
        
        cartPanel.addEventListener('touchend', function(e) {
            if (!cartOpen) return;
            
            const currentY = e.changedTouches[0].clientY;
            const diff = currentY - startY;
            
            if (diff > 100) {
                closeCart();
            } else {
                cartPanel.style.transform = 'translateY(0)';
            }
        }, { passive: true });
        
        // Category filter functionality
        const categoryButtons = document.querySelectorAll('.category-btn');
        const productCards = document.querySelectorAll('.product-card');
        
        categoryButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                categoryButtons.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                const category = button.getAttribute('data-category');
                
                // Filter products
                productCards.forEach(card => {
                    if (category === 'all') {
                        card.style.display = 'flex';
                    } else {
                        if (card.getAttribute('data-category') === category) {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            });
        });
        
        // Mobile nav toggle
        const navToggle = document.querySelector('.nav-toggle');
        const mainNav = document.querySelector('.main-nav');
        
        navToggle.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });
    });
    
    function addToCart(nama, harga, foto) {
        // Haptic feedback on mobile
        if ('vibrate' in navigator) {
            navigator.vibrate(50);
        }
        
        let idx = cart.findIndex(item => item.nama === nama);
        if (idx > -1) {
            cart[idx].qty++;
        } else {
            cart.push({nama, harga, qty: 1, foto});
        }
        
        // Save to localStorage
        localStorage.setItem('pinepaoCart', JSON.stringify(cart));
        
        updateCartBadge();
        renderCart();
        
        // Show notification
        showNotification('Produk ditambahkan ke keranjang!');
        
        // Show cart if it's not already open
        if (!cartOpen) {
            showCart();
        }
        
        // Visual feedback
        const btn = event.currentTarget;
        btn.classList.add('active');
        setTimeout(() => {
            btn.classList.remove('active');
        }, 300);
    }
    
    function showNotification(message) {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.classList.add('show');
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }
    
    function updateCartBadge() {
        const totalItems = cart.reduce((total, item) => total + item.qty, 0);
        document.getElementById('cartBadge').textContent = totalItems;
    }
    
    function toggleCart() {
        if (cartOpen) {
            closeCart();
        } else {
            showCart();
        }
    }
    
    function showCart() {
        document.getElementById('cartPanel').classList.add('active');
        cartOpen = true;
        renderCart();
    }
    
    function closeCart() {
        document.getElementById('cartPanel').classList.remove('active');
        cartOpen = false;
    }
    
    function renderCart() {
        const cartList = document.getElementById('cartList');
        const cartTotal = document.getElementById('cartTotal');
        
        if (cart.length === 0) {
            cartList.innerHTML = '<div class="empty-cart">Keranjang kosong</div>';
            cartTotal.textContent = '';
            return;
        }
        
        let listHTML = '';
        let total = 0;
        
        cart.forEach((item, i) => {
            const itemTotal = item.harga * item.qty;
            total += itemTotal;
            
            listHTML += `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.nama}</div>
                        <div class="cart-item-price">Rp ${item.harga.toLocaleString('id-ID')}</div>
                    </div>
                    <div class="cart-item-controls">
                        <button class="qty-btn" onclick="changeQty(${i}, -1)">-</button>
                        <span class="cart-item-qty">${item.qty}</span>
                        <button class="qty-btn" onclick="changeQty(${i}, 1)">+</button>
                    </div>
                </div>
            `;
        });
        
        cartList.innerHTML = listHTML;
        cartTotal.textContent = `Total: Rp ${total.toLocaleString('id-ID')}`;
    }
    
    function changeQty(index, delta) {
        cart[index].qty += delta;
        
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        
        // Save to localStorage
        localStorage.setItem('pinepaoCart', JSON.stringify(cart));
        
        updateCartBadge();
        renderCart();
        
        // Haptic feedback
        if ('vibrate' in navigator) {
            navigator.vibrate(30);
        }
    }
    
    function clearCart() {
        cart = [];
        localStorage.removeItem('pinepaoCart');
        updateCartBadge();
        renderCart();
        
        // Haptic feedback
        if ('vibrate' in navigator) {
            navigator.vibrate(70);
        }
        
        showNotification('Keranjang dikosongkan');
    }
    
    function checkoutCart() {
        if (cart.length === 0) {
            showNotification('Keranjang masih kosong!');
            return;
        }
        
        // Format pesan WhatsApp
        let message = "Halo, saya ingin memesan:\n\n";
        let total = 0;
        
        cart.forEach(item => {
            const itemTotal = item.harga * item.qty;
            total += itemTotal;
            message += `- ${item.nama} (${item.qty} x Rp ${item.harga.toLocaleString('id-ID')}) = Rp ${itemTotal.toLocaleString('id-ID')}\n`;
        });
        
        message += `\nTotal: Rp ${total.toLocaleString('id-ID')}\n`;
        message += "\nTerima kasih!";
        
        // Encode message for URL
        const encodedMessage = encodeURIComponent(message);
        const phoneNumber = "6285795573451"; // Nomor WhatsApp pinepao
        
        // Open WhatsApp
        window.open(`https://wa.me/${phoneNumber}?text=${encodedMessage}`, '_blank');
        
        // Haptic feedback
        if ('vibrate' in navigator) {
            navigator.vibrate([50, 50, 50]);
        }
        
        // Clear cart after ordering
        clearCart();
        closeCart();
    }
    
    // Image lazy loading enhancement
    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('.product-image');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        }, { rootMargin: '0px 0px 200px 0px' });
        
        images.forEach(img => {
            if (!img.classList.contains('loaded')) {
                imageObserver.observe(img);
            }
        });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Close mobile nav if open
                document.querySelector('.main-nav').classList.remove('active');
            }
        });
    });
    </script>
</body>
</html>