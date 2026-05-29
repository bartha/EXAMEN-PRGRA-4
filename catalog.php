<div class="hero-banner mb-5 mt-4">
    <div>
        <h1 class="display-4 fw-bold">SmartHome <span style="color:var(--neon-blue)">Exclusive</span></h1>
        <p class="lead">La mejor tecnología de Cochabamba con 20% de ahorro directo.</p>
        <button class="btn btn-info rounded-pill px-4">Ver Ofertas</button>
    </div>
</div>

<div class="row mb-5 align-items-center">
    <div class="col-md-8">
        <div class="d-flex gap-3 overflow-auto pb-2">
            <a href="index.php?url=home" class="category-pill <?= !isset($_GET['category']) ? 'active' : '' ?>">Todos</a>
            <a href="index.php?url=home&category=Línea Blanca" class="category-pill <?= ($_GET['category'] ?? '') == 'Línea Blanca' ? 'active' : '' ?>">Línea Blanca</a>
            <a href="index.php?url=home&category=Televisores" class="category-pill <?= ($_GET['category'] ?? '') == 'Televisores' ? 'active' : '' ?>">Televisores</a>
            <a href="index.php?url=home&category=Audio" class="category-pill <?= ($_GET['category'] ?? '') == 'Audio' ? 'active' : '' ?>">Audio</a>
            <a href="index.php?url=home&category=Cocina" class="category-pill <?= ($_GET['category'] ?? '') == 'Cocina' ? 'active' : '' ?>">Cocina</a>
        </div>
    </div>
    <div class="col-md-4">
        <form action="index.php" method="GET" class="position-relative">
            <input type="hidden" name="url" value="home">
            <input type="text" name="search" class="form-control rounded-pill bg-dark border-secondary text-white ps-4" placeholder="Buscar productos..." value="<?= $_GET['search'] ?? '' ?>">
            <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
        </form>
    </div>
</div>

<div class="row">
    <?php foreach($products as $p): ?>
    <div class="col-md-3 mb-4">
        <div class="product-card h-100 p-4 d-flex flex-column position-relative">
            <?php if($p['stock'] < 3): ?>
                <span class="badge bg-danger position-absolute top-0 end-0 m-3">Últimas unidades</span>
            <?php endif; ?>
            <a href="index.php?url=product_detail&id=<?= $p['id'] ?>" class="text-decoration-none">
                <div class="product-img-container mb-3">
                    <img src="<?= $p['img'] ?>" class="img-fluid product-img" onerror="this.onerror=null;this.src='assets/img/products/no-image.jpg'">
                </div>
                <small class="text-info text-uppercase"><?= $p['brand'] ?></small>
                <h6 class="fw-bold text-white"><?= $p['name'] ?></h6>
            </a>
            <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block text-decoration-line-through">Bs. <?= number_format($p['price']*1.15, 2) ?></small>
                        <span class="price-venta">Bs. <?= number_format($p['price'], 2) ?></span>
                    </div>
                    <a href="index.php?url=add_to_cart&id=<?= $p['id'] ?>" class="btn btn-info rounded-circle p-2 shadow-sm">
                        <i class="fas fa-cart-plus"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>