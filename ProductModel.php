<?php
class ProductModel {
    public function getAll() {
        return $_SESSION['products'] ?? [];
    }

    public function save($data) {
        // REQUISITO: Cálculo automático del 20% de ganancia
        $cost = floatval($data['cost']);
        $profit = $cost * 0.20;
        $price = $cost + $profit;

        $newProduct = [
            'id' => time(),
            'name' => $data['name'],
            'brand' => $data['brand'],
            'category' => $data['category'] ?? 'General',
            'cost' => $cost,
            'profit' => $profit,
            'price' => $price,
            'stock' => intval($data['stock']),
            'img' => $data['img'] ?: 'assets/img/products/no-image.jpg'
        ];

        $_SESSION['products'] = array_merge([$newProduct], $this->getAll());
        return true;
    }

    public function getStats() {
        $products = $this->getAll();
        $totalCost = array_sum(array_column($products, 'cost'));
        $totalValue = array_sum(array_column($products, 'price'));
        $lowStock = array_filter($products, function($p) { return $p['stock'] <= 3; });
        
        return [
            'count' => count($products),
            'investment' => $totalCost,
            'projected_profit' => $totalValue - $totalCost,
            'stock_total' => array_sum(array_column($products, 'stock')),
            'low_stock_count' => count($lowStock),
            'low_stock_items' => $lowStock
        ];
    }

    public function getById($id) {
        foreach ($this->getAll() as $p) if ($p['id'] == $id) return $p;
        return null;
    }

    public function delete($id) {
        $products = $this->getAll();
        $_SESSION['products'] = array_filter($products, function($p) use ($id) {
            return $p['id'] != $id;
        });
        return true;
    }
}