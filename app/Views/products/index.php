<!-- File: app/Views/products/index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Toko Elektronik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #ffc107;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            transition: all 0.2s ease-in-out;
            background-color: #fff;
        }
        .product-card:hover {
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
        }
        .product-image {
            height: 180px;
            object-fit: contain;
            margin-bottom: 10px;
        }
        .price {
            font-size: 18px;
            font-weight: bold;
            color: #198754;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 30px 0;
            margin-top: auto;
        }
        footer a {
            color: #ffc107;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Belanja Asoy</a>
            <form class="d-flex w-50 mx-auto">
                <input class="form-control me-2" type="search" placeholder="Cari produk..." aria-label="Search">
                <button class="btn btn-dark" type="submit">Cari</button>
            </form>
            <div>
                <a href="<?= base_url('login') ?>" class="btn btn-outline-dark me-2">Login</a>
                <a href="#" class="btn btn-dark">Keranjang</a>
            </div>
        </div>
    </nav>

    <!-- Produk -->
    <div class="container py-5">
        <h2 class="mb-4">Daftar Produk</h2>
        <div class="row">
            <?php if (!empty($products)) : ?>
                <?php foreach ($products as $product) : ?>
                    <div class="col-md-3">
                        <div class="product-card text-center">
                            <img src="<?= base_url('uploads/' . $product['image']) ?>" class="img-fluid product-image" alt="<?= esc($product['name']) ?>">
                            <h5 class="mb-1 mt-2"><?= esc($product['name']) ?></h5>
                            <p class="price">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                            <a href="#" class="btn btn-sm btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-muted">Tidak ada produk tersedia.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-1">&copy; <?= date('Y') ?> Hafidz Nugraha - All Rights Reserved.</p>
            <p class="mb-0">
                <a href="#">Tentang Kami</a> | 
                <a href="#">Kontak</a> | 
                <a href="#">Kebijakan Privasi</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
