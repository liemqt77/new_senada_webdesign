<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senada Bloom Florist</title>
    <!-- Link ke File CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Senada Bloom Florist</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div>
            <h1>Selamat Datang di Senada Bloom Florist</h1>
            <p>Kami menyediakan berbagai macam bunga segar untuk momen istimewa Anda!</p>
            <a href="#" class="btn btn-light btn-lg">Lihat Koleksi Kami</a>
        </div>
    </section>

    <!-- Services Section -->
    <section class="container my-5">
        <h2 class="text-center mb-4">Layanan Kami</h2>
        <div class="row">
            <!-- Service Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-flower3"></i>
                    </div>
                    <h3>Karangan Bunga</h3>
                    <p>Karangan bunga segar untuk berbagai acara seperti pernikahan, ulang tahun, dan acara lainnya.</p>
                </div>
            </div>
            <!-- Service Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <h3>Hadiah Bunga</h3>
                    <p>Kirimkan bunga sebagai hadiah untuk orang yang Anda sayangi dengan berbagai pilihan yang indah.</p>
                </div>
            </div>
            <!-- Service Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h3>Pengiriman Bunga</h3>
                    <p>Pengiriman bunga tepat waktu ke seluruh area dengan layanan yang cepat dan terpercaya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-light py-4">
        <div class="container text-center">
            <p>&copy; 2025 Senada Bloom Florist. All rights reserved.</p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <!-- Link ke File JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>
