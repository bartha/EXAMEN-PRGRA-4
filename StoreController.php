<?php
class StoreController extends Controller {
    private $model;

    public function index() {
        $this->model = new ProductModel();
        $products = $this->model->getAll();
        
        // Filtros y Búsqueda
        $category = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? null;

        if ($category) {
            $products = array_filter($products, fn($p) => $p['category'] == $category);
        }
        if ($search) {
            $products = array_filter($products, fn($p) => stripos($p['name'], $search) !== false || stripos($p['brand'], $search) !== false);
        }

        $this->render('store/catalog', ['products' => $products, 'title' => 'Catálogo Premium']);
    }

    public function detail($id) {
        $this->model = new ProductModel();
        $product = $this->model->getById($id);
        if (!$product) header("Location: index.php");
        $this->render('store/detail', ['product' => $product, 'title' => $product['name']]);
    }

    public function addToCart($id) {
        $this->model = new ProductModel();
        $product = $this->model->getById($id);
        if ($product) {
            $_SESSION['cart'][] = $product;
        }
        $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php?url=home';
        header("Location: " . $redirect);
    }

    public function removeFromCart($id) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php?url=home';
        header("Location: " . $redirect);
    }
}
?>