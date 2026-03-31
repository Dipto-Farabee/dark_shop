<?php
/**
 * Cart Controller — AJAX cart operations.
 */
class CartController extends Controller {
    public function add(array $p): void {
        $productId = (int)($this->input('product_id') ?: ($_POST['product_id'] ?? 0));
        if (!$productId) { $this->json(['success'=>false,'message'=>'Invalid product']); }

        $product = DB::queryOne('SELECT id, status FROM products WHERE id = ? AND status = "active"', [$productId]);
        if (!$product) { $this->json(['success'=>false,'message'=>'Product not found'], 404); }

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $_SESSION['cart'][$productId] = 1; // Digital = qty always 1

        $this->json(['success'=>true, 'count'=>count($_SESSION['cart']), 'message'=>'Added to cart']);
    }

    public function buyNow(array $p): void {
        $productId = (int)($this->input('product_id') ?: ($_POST['product_id'] ?? 0));
        if (!$productId) { Flash::set('error', 'Invalid product'); $this->redirect('/'); }

        $product = DB::queryOne('SELECT id, status FROM products WHERE id = ? AND status = "active"', [$productId]);
        if (!$product) { Flash::set('error', 'Product not found'); $this->redirect('/'); }

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $_SESSION['cart'][$productId] = 1;

        $this->redirect('/checkout');
    }

    public function remove(array $p): void {
        $productId = (int)($this->input('product_id') ?: ($_POST['product_id'] ?? 0));
        unset($_SESSION['cart'][$productId]);
        $this->json(['success'=>true, 'count'=>count($_SESSION['cart'] ?? [])]);
    }

    public function clear(array $p): void {
        $_SESSION['cart'] = [];
        $this->json(['success'=>true, 'count'=>0]);
    }

    public function empty(array $p): void {
        $_SESSION['cart'] = [];
        Flash::set('info', 'Your cart has been emptied.');
        $this->redirect('/shop');
    }

    public function count(array $p): void {
        $this->json(['count'=>count($_SESSION['cart'] ?? [])]);
    }
}
