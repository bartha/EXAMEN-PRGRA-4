<div class="d-flex mb-4 gap-3 overflow-auto pb-2">
    <a href="#" class="category-pill active">Todos</a>
    <a href="#" class="category-pill">Línea Blanca</a>
    <a href="#" class="category-pill">Televisores</a>
    <a href="#" class="category-pill">Audio</a>
    <a href="#" class="category-pill">Cocina</a>
</div>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="glass-panel text-center">
            <h6 class="text-muted">Productos</h6>
            <h3 class="text-info"><?= $stats['count'] ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-panel text-center">
            <h6 class="text-muted">Inversión (Costo)</h6>
            <h3>Bs. <?= number_format($stats['investment'], 2) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-panel text-center">
            <h6 class="text-muted">Ganancia (20%)</h6>
            <h3 style="color:var(--neon-green)">Bs. <?= number_format($stats['projected_profit'], 2) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-panel text-center">
            <h6 class="text-muted">Items en Stock</h6>
            <h3><?= $stats['stock_total'] ?></h3>
        </div>
    </div>
</div>

    <?php if($stats['low_stock_count'] > 0): ?>
    <div class="col-12 mt-4">
        <div class="alert alert-warning bg-warning bg-opacity-10 border-warning text-warning rounded-4">
            <i class="fas fa-exclamation-triangle me-2"></i> 
            Atención: Tienes <strong><?= $stats['low_stock_count'] ?></strong> productos con stock bajo (menos de 3 unidades).
        </div>
    </div>
    <?php endif; ?>

<div class="row mt-5">
    <div class="col-md-8">
        <div class="glass-panel">
            <h5>Análisis de Rentabilidad</h5>
            <canvas id="profitChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-panel">
            <h5>Top Marcas</h5>
            <ul class="list-unstyled mt-3">
                <li>Samsung <span class="float-end text-info">45%</span></li>
                <hr class="bg-secondary">
                <li>LG <span class="float-end text-info">30%</span></li>
                <hr class="bg-secondary">
                <li>Otras <span class="float-end text-info">25%</span></li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('profitChart');
new Chart(ctx, { type: 'bar', data: { labels: ['Inversión', 'Ganancia Proyectada'], datasets: [{ label: 'Moneda (Bs)', data: [<?= $stats['investment'] ?>, <?= $stats['projected_profit'] ?>], backgroundColor: ['#00d2ff', '#39ff14'] }] } });
</script>