<?php
class CartController extends Controller {

    public function index() {
        $this->requireLogin();

        $cartModel = new Cart();
        $items = $cartModel->getCartItems($_SESSION['user_id']);
        $total = $cartModel->getCartTotal($_SESSION['user_id']);

        $this->view('cart/index', [
            'items' => $items,
            'total' => $total
        ]);
    }

    public function add() {
        if (!$this->isLoggedIn()) {
            $this->jsonResponse(['success' => false, 'message' => 'Please login first'], 401);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;

            if ($productId <= 0 || $quantity <= 0) {
                $this->jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
            }

            $productModel = new Product();
            $product = $productModel->findById($productId);

            if (!$product) {
                $this->jsonResponse(['success' => false, 'message' => 'Product not found'], 404);
            }

            if ($product['stock'] < $quantity) {
                $this->jsonResponse(['success' => false, 'message' => 'Insufficient stock'], 400);
            }

            $cartModel = new Cart();
            $success = $cartModel->addToCart($_SESSION['user_id'], $productId, $quantity);

            if ($success) {
                $cartCount = $cartModel->getCartCount($_SESSION['user_id']);
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Product added to cart',
                    'cart_count' => $cartCount
                ]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Failed to add to cart'], 500);
            }
        }
    }

    public function update() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 0;

            if ($quantity <= 0) {
                $this->jsonResponse(['success' => false, 'message' => 'Invalid quantity'], 400);
            }

            $productModel = new Product();
            $product = $productModel->findById($productId);

            if ($product['stock'] < $quantity) {
                $this->jsonResponse(['success' => false, 'message' => 'Insufficient stock'], 400);
            }

            $cartModel = new Cart();
            $success = $cartModel->updateQuantity($_SESSION['user_id'], $productId, $quantity);

            if ($success) {
                $total = $cartModel->getCartTotal($_SESSION['user_id']);
                $subtotal = $product['price'] * $quantity;

                $this->jsonResponse([
                    'success' => true,
                    'subtotal' => number_format($subtotal, 2),
                    'total' => number_format($total, 2)
                ]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Update failed'], 500);
            }
        }
    }

    public function remove() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;

            $cartModel = new Cart();
            $success = $cartModel->removeItem($_SESSION['user_id'], $productId);

            if ($success) {
                $total = $cartModel->getCartTotal($_SESSION['user_id']);
                $cartCount = $cartModel->getCartCount($_SESSION['user_id']);

                $this->jsonResponse([
                    'success' => true,
                    'total' => number_format($total, 2),
                    'cart_count' => $cartCount
                ]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Remove failed'], 500);
            }
        }
    }

    public function count() {
        if (!$this->isLoggedIn()) {
            $this->jsonResponse(['count' => 0]);
        }

        $cartModel = new Cart();
        $count = $cartModel->getCartCount($_SESSION['user_id']);

        $this->jsonResponse(['count' => $count]);
    }
}

