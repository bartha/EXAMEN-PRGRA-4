<nav aria-label="breadcrumb">
  <ol class="breadcrumb mt-3">
    <li class="breadcrumb-item"><a href="index.php?url=home" class="text-info">Tienda</a></li>
    <li class="breadcrumb-item active text-muted" aria-current="page"><?= $product['category'] ?></li>
  </ol>
</nav>

<div class="row mt-4 align-items-center">
    <div class="col-md-6 mb-4">
        <div class="glass-panel text-center p-5">
            <img src="<?= $product['img'] ?>" class="img-fluid" style="max-height: 400px; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.5));" onerror="this.onerror=null;this.src='assets/img/products/no-image.jpg'">
        </div>
    </div>
    <div class="col-md-6 ps-md-5">
        <small class="text-info text-uppercase fw-bold letter-spacing-2"><?= $product['brand'] ?></small>
        <h1 class="display-5 fw-bold mb-3"><?= $product['name'] ?></h1>
        <div class="badge bg-dark border border-secondary mb-4 p-2 px-3"><?= $product['category'] ?></div>
        
        <div class="mb-5">
            <h6 class="text-muted text-decoration-line-through mb-0">Bs. <?= number_format($product['price']*1.15, 2) ?></h6>
            <h2 class="display-6 fw-bold text-success">Bs. <?= number_format($product['price'], 2) ?></h2>
            <p class="text-muted small mt-2"><i class="fas fa-check-circle text-info me-2"></i> Stock disponible: <?= $product['stock'] ?> unidades</p>
        </div>

        <div class="d-flex gap-3">
            <a href="index.php?url=add_to_cart&id=<?= $product['id'] ?>" class="btn btn-info rounded-pill px-5 py-3 fw-bold flex-grow-1">
                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
            </a>
            <button class="btn btn-outline-light rounded-pill px-4"><i class="far fa-heart"></i></button>
        </div>
    </div>
</div>