<?php
session_start();

// Autocarga básica de clases
spl_autoload_register(function ($class) {
    $paths = ["", "core/", "controllers/", "models/"];
    foreach ($paths as $path) {
        if (file_exists($path . "$class.php")) {
            require_once $path . "$class.php";
            return;
        }
    }
});

// Precarga de 10 productos en Sesión (Simulación de DB)
// Agregamos un parámetro para resetear la sesión y forzar la recarga de imágenes
if (isset($_GET['reset_factory'])) {
    unset($_SESSION['products']);
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['products']) || empty($_SESSION['products'])) {
    $init = [
        ['id'=>1, 'name'=>'Refri Samsung French Door', 'brand'=>'Samsung', 'category'=>'Línea Blanca', 'cost'=>8500, 'stock'=>5, 'img'=>'assets/img/products/refrigerador-lg.jpg'],
        ['id'=>2, 'name'=>'Smart TV 65" Neo QLED', 'brand'=>'Samsung', 'category'=>'Televisores', 'cost'=>12000, 'stock'=>8, 'img'=>'assets/img/products/tv-samsung.jpg'],
        ['id'=>3, 'name'=>'Lavadora LG AI DD 20kg', 'brand'=>'LG', 'category'=>'Línea Blanca', 'cost'=>4500, 'stock'=>2, 'img'=>'assets/img/products/lavadora-lg.jpg'],
        ['id'=>4, 'name'=>'Microondas Mirror Design', 'brand'=>'Samsung', 'category'=>'Cocina', 'cost'=>1200, 'stock'=>15, 'img'=>'assets/img/products/microondas.jpg'],
        ['id'=>5, 'name'=>'Cocina a Inducción Pro', 'brand'=>'Bosch', 'category'=>'Cocina', 'cost'=>5800, 'stock'=>4, 'img'=>'assets/img/products/cocina-bosch.jpg'],
        ['id'=>6, 'name'=>'Aire Acondicionado WindFree', 'brand'=>'Samsung', 'category'=>'Climatización', 'cost'=>3500, 'stock'=>10, 'img'=>'assets/img/products/aire-samsung.jpg'],
        ['id'=>7, 'name'=>'Parlante Torre de Sonido', 'brand'=>'Sony', 'category'=>'Audio', 'cost'=>2800, 'stock'=>20, 'img'=>'assets/img/products/parlante-sony.jpg'],
        ['id'=>8, 'name'=>'Licuadora Ninja Professional', 'brand'=>'Ninja', 'category'=>'Pequeños Electro', 'cost'=>1500, 'stock'=>25, 'img'=>'assets/img/products/licuadora-ninja.jpg'],
        ['id'=>9, 'name'=>'Freidora de Aire Digital', 'brand'=>'Oster', 'category'=>'Pequeños Electro', 'cost'=>950, 'stock'=>30, 'img'=>'assets/img/products/freidora-oster.jpg'],
        ['id'=>10, 'name'=>'Aspiradora Robot Serie 9', 'brand'=>'iRobot', 'category'=>'Limpieza', 'cost'=>4200, 'stock'=>6, 'img'=>'assets/img/products/robot-aspiradora.jpg'],
    ];
    
    // Aplicar cálculo automático del 20%
    foreach ($init as &$p) {
        $p['profit'] = $p['cost'] * 0.20;
        $p['price'] = $p['cost'] + $p['profit'];
    }
    $_SESSION['products'] = $init;
}
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Router Simple
$page = $_GET['url'] ?? 'home';

if ($page == 'home') {
    (new StoreController())->index();
} elseif ($page == 'product_detail') {
    (new StoreController())->detail($_GET['id'] ?? null);
} elseif ($page == 'add_to_cart') {
    (new StoreController())->addToCart($_GET['id'] ?? null);
} elseif ($page == 'remove_from_cart') {
    (new StoreController())->removeFromCart($_GET['id'] ?? null);
} elseif ($page == 'clear_cart') {
    (new StoreController())->clearCart();
} elseif ($page == 'admin') {
    (new AdminController())->dashboard();
} elseif ($page == 'inventory') {
    (new AdminController())->inventory();
} elseif ($page == 'add_product') {
    (new AdminController())->add();
} elseif ($page == 'delete_product') {
    (new AdminController())->delete($_GET['id'] ?? null);
} else {
    echo "404 Not Found";
}