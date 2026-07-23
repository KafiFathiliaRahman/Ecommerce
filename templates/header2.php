<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Fanthastic Fathilia'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #af1738; --secondary-color: #2c3e50; }
        .navbar { background-color: white !important; border-bottom: 1px solid #eee; }
        .btn-primary { background-color: var(--primary-color); border: none; }
        .btn-primary:hover { background-color: #16f3ff; }
        .card-product:hover { transform: translateY(-5px); transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        body { background-color: #f8f9fa; }
        .bg-success{
            background: linear-gradient(135deg, #a72828, #fff700) !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-bag-heart-fill text-primary fs-3 me-2"></i>
                <span class="fw-bold text-dark">SMK<span class="text-success">PEDIA</span></span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex ms-auto me-3 w-50">
                    <div class="input-group">
                        <input class="form-control border-end-0" type="search" placeholder="Cari produk favoritmu...">
                        <button class="btn btn-outline-danger border-start-0" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <form class="d-flex ms-auto me-3 w-30">
                    <div class="input-group">
                        <input class="form-control border-end-0 text-white" type="search" placeholder="Produk Yang anda pilih">
                        <button class="btn btn-outline-primary border-start-0" type="submit">
                            <i class="bi bi-star"></i>
                        </button>
                    </div>
                </form>
                
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item me-3">
                        <a class="nav-link position-relative" href="#">
                            <i class="bi bi-cart3 fs-5 text-danger"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning px-4 text-white" href="admin.php">Atur Produk Anda</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="py-4">
