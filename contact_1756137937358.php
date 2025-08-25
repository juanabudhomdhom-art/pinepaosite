<?php
require_once 'includes/header.php';
?>

<section class="contact py-5">
    <div class="container">
        <h2 class="text-center mb-5">Hubungi Kami</h2>
        <div class="row">
            <div class="col-md-6">
                <form id="contactForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan</label>
                        <textarea class="form-control" id="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                </form>
            </div>
            <div class="col-md-6">
                <div class="contact-info">
                    <h4>Informasi Kontak</h4>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Bakpao No. 123, Jakarta Selatan</p>
                    <p><i class="fas fa-phone me-2"></i> +62 123 456 789</p>
                    <p><i class="fas fa-envelope me-2"></i> info@pinepao.com</p>
                    <p><i class="fas fa-clock me-2"></i> Senin - Jumat: 08:00 - 17:00</p>
                    <p><i class="fas fa-clock me-2"></i> Sabtu - Minggu: 09:00 - 15:00</p>
                    
                    <div class="mt-4">
                        <h4>Hubungi Kami via WhatsApp</h4>
                        <a href="https://wa.me/62123456789" class="btn btn-success" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Chat Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>