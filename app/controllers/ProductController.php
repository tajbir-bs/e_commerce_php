<?php
class ProductController extends Controller {

    public function index() {
        $productModel = new Product();
        $products = $productModel->getProductsWithCategory();

        $this->view('product/index', ['products' => $products]);
    }

    public function category($id) {
        $productModel = new Product();
        $categoryModel = new Category();

        $products = $productModel->getProductsByCategory($id);
        $category = $categoryModel->findById($id);

        $this->view('product/category', [
            'products' => $products,
            'category' => $category
        ]);
    }

    public function checkDiscount() {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $productId = $data['product_id'] ?? 0;

        if ($productId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            return;
        }

        $randomChance = rand(1, 100);

        if ($randomChance <= 5) {
            $discount = 50;
        } elseif ($randomChance <= 15) {
            $discount = 25;
        } elseif ($randomChance <= 35) {
            $discount = 10;
        } elseif ($randomChance <= 55) {
            $discount = 5;
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'No discount']);
            return;
        }

        $this->jsonResponse([
            'success' => true,
            'discount' => $discount,
            'product_id' => $productId
        ]);
    }
}

