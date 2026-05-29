<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHome Shop | <?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?url=home">
                <i class="fas fa-bolt text-info"></i> SMARTHOME
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php?url=home">Tienda</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?url=admin">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?url=inventory">Inventario</a></li>
                    <li class="nav-item ms-lg-3">
                        <button class="btn btn-info rounded-pill px-3" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar">
                            <i class="fas fa-shopping-cart"></i> <span class="badge bg-dark"><?= count($_SESSION['cart'] ?? []) ?></span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <?php include $viewFile; ?>
    </div>

    <!-- Sidebar de Carrito -->
    <div class="offcanvas offcanvas-end bg-dark text-white" tabindex="-1" id="cartSidebar">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold">Tu Carrito</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <?php if(empty($_SESSION['cart'])): ?>
                <p class="text-center text-muted mt-5">Tu carrito está vacío</p>
            <?php else: ?>
                <div class="list-group list-group-flush bg-transparent">
                    <?php 
                    $total = 0;
                    foreach($_SESSION['cart'] as $item): 
                        $total += $item['price'];
                    ?>
                    <div class="list-group-item bg-transparent text-white border-secondary d-flex align-items-center gap-3 py-3">
                        <img src="<?= $item['img'] ?>" width="50" height="50" style="object-fit: cover;" class="rounded" onerror="this.onerror=null;this.src='assets/img/products/no-image.jpg'">
                        <div class="flex-grow-1">
                            <h6 class="mb-0 small"><?= $item['name'] ?></h6>
                            <span class="text-info small">Bs. <?= number_format($item['price'], 2) ?></span>
                        </div>
                        <a href="index.php?url=remove_from_cart&id=<?= $item['id'] ?>" class="text-danger"><i class="fas fa-times"></i></a>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 border-top border-secondary pt-3">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total:</span>
                        <span class="fw-bold text-info">Bs. <?= number_format($total, 2) ?></span>
                    </div>
                    <button class="btn btn-info w-100 rounded-pill py-2 fw-bold">Finalizar Compra</button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="mt-5 py-5 border-top border-secondary">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-4 text-info">SMARTHOME</h5>
                    <p class="text-muted small">Tu destino premium para tecnología en Cochabamba. Innovación y calidad garantizada.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Enlaces Rápidos</h6>
                    <ul class="list-unstyled text-muted small">
                        <li>Tienda</li>
                        <li>Nosotros</li>
                        <li>Garantía</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Síguenos</h6>
                    <div class="d-flex gap-3 text-muted">
                        <i class="fab fa-facebook-f"></i>
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-tiktok"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>