<?php
class AdminController extends Controller {
    private $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function dashboard() {
        $stats = $this->model->getStats();
        $this->render('admin/dashboard', ['stats' => $stats, 'title' => 'Panel de Control']);
    }

    public function inventory() {
        $products = $this->model->getAll();
        $this->render('admin/inventory', ['products' => $products, 'title' => 'Gestión de Inventario']);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->save($_POST);
            header("Location: index.php?url=inventory");
            exit;
        }
    }

    public function delete($id) {
        if ($id) {
            $this->model->delete($id);
        }
        header("Location: index.php?url=inventory");
        exit;
    }
}
?>