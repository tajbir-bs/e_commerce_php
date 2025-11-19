<?php
class HomeController extends Controller {

    public function index() {
        $productModel = new Product();
        $categoryModel = new Category();

        $products = $productModel->getProductsWithCategory(12);
        $categories = $categoryModel->findAll();

        $this->view('home/index', [
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function search() {
        if (isset($_GET['q'])) {
            $productModel = new Product();
            $products = $productModel->searchProducts($_GET['q']);

            if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['ajax'])) {
                $this->jsonResponse(['success' => true, 'products' => $products]);
            }

            $this->view('home/search', ['products' => $products, 'query' => $_GET['q']]);
        } else {
            $this->redirect('home/index');
        }
    }
}