<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Gestión de <span class="text-info">Productos</span></h2>
    <button class="btn btn-info rounded-pill" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-2"></i> Nuevo Producto
    </button>
</div>

<div class="glass-panel overflow-hidden">
    <table class="table table-dark table-hover mb-0">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Producto</th>
                <th>Costo (Bs)</th>
                <th>Ganancia (20%)</th>
                <th>Venta (Bs)</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $p): ?>
            <tr>
                <td><img src="<?= $p['img'] ?>" width="40" height="40" style="object-fit: cover;" class="rounded" onerror="this.onerror=null;this.src='assets/img/products/no-image.jpg'"></td>
                <td><strong><?= $p['name'] ?></strong><br><small class="text-muted"><?= $p['brand'] ?></small></td>
                <td><?= number_format($p['cost'], 2) ?></td>
                <td class="text-success">+ <?= number_format($p['profit'], 2) ?></td>
                <td class="text-info fw-bold"><?= number_format($p['price'], 2) ?></td>
                <td><span class="badge bg-secondary"><?= $p['stock'] ?> uds</span></td>
                <td>
                    <a href="index.php?url=delete_product&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('¿Eliminar producto?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Agregar -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <form action="index.php?url=add_product" method="POST">
                <div class="modal-body p-4">
                    <h5 class="mb-4">Agregar Electrodoméstico</h5>
                    <div class="mb-3"><input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="Nombre del producto" required></div>
                    <div class="mb-3"><input type="text" name="brand" class="form-control bg-dark text-white border-secondary" placeholder="Marca (Samsung, LG, etc.)" required></div>
                    <div class="mb-3">
                        <select name="category" class="form-select bg-dark text-white border-secondary">
                            <option value="Línea Blanca">Línea Blanca</option>
                            <option value="Televisores">Televisores</option>
                            <option value="Audio">Audio</option>
                            <option value="Cocina">Cocina</option>
                            <option value="Pequeños Electro">Pequeños Electro</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col"><input type="number" step="0.01" name="cost" class="form-control bg-dark text-white border-secondary" placeholder="Costo Compra" required></div>
                        <div class="col"><input type="number" name="stock" class="form-control bg-dark text-white border-secondary" placeholder="Stock Inicial" required></div>
                    </div>
                    <div class="mb-4"><input type="text" name="img" class="form-control bg-dark text-white border-secondary" placeholder="URL o ruta local (ej. img/refri.jpg)"></div>
                    <button type="submit" class="btn btn-info w-100 rounded-pill py-2 fw-bold">Guardar y Calcular Precio</button>
                </div>
            </form>
        </div>
    </div>
</div>