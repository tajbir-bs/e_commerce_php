<?php
class AdminController extends Controller {

    public function index() {
        $this->requireAdmin();

        $productModel = new Product();
        $userModel = new User();
        $categoryModel = new Category();

        $productCount = $productModel->count();
        $userCount = $userModel->count();
        $categoryCount = $categoryModel->count();

        $this->view('admin/index', [
            'productCount' => $productCount,
            'userCount' => $userCount,
            'categoryCount' => $categoryCount
        ]);
    }

    // Product CRUD
    public function products() {
        $this->requireAdmin();

        $productModel = new Product();
        $products = $productModel->getProductsWithCategory();

        $this->view('admin/products', ['products' => $products]);
    }

    public function createProduct() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = [];

            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            $categoryId = $_POST['category_id'] ?? 0;

            // Validation
            if (empty($name)) $errors[] = 'Name is required';
            if ($price <= 0) $errors[] = 'Price must be greater than 0';
            if ($stock < 0) $errors[] = 'Stock cannot be negative';

            if (empty($errors)) {
                $productModel = new Product();
                $success = $productModel->create([
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'category_id' => $categoryId,
                    'image' => 'default.jpg'
                ]);

                if ($success) {
                    if (isset($_POST['ajax'])) {
                        $this->jsonResponse(['success' => true, 'message' => 'Product created successfully']);
                    }
                    $this->redirect('admin/products');
                } else {
                    $errors[] = 'Failed to create product';
                }
            }

            if (isset($_POST['ajax'])) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 400);
            }
        }

        $categoryModel = new Category();
        $categories = $categoryModel->findAll();

        $this->view('admin/product-form', ['categories' => $categories]);
    }

    public function editProduct($id) {
        $this->requireAdmin();

        $productModel = new Product();
        $product = $productModel->findById($id);

        if (!$product) {
            $this->redirect('admin/products');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = [];

            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            $categoryId = $_POST['category_id'] ?? 0;

            // Validation
            if (empty($name)) $errors[] = 'Name is required';
            if ($price <= 0) $errors[] = 'Price must be greater than 0';
            if ($stock < 0) $errors[] = 'Stock cannot be negative';

            if (empty($errors)) {
                $success = $productModel->update($id, [
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'category_id' => $categoryId
                ]);

                if ($success) {
                    if (isset($_POST['ajax'])) {
                        $this->jsonResponse(['success' => true, 'message' => 'Product updated successfully']);
                    }
                    $this->redirect('admin/products');
                } else {
                    $errors[] = 'Failed to update product';
                }
            }

            if (isset($_POST['ajax'])) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 400);
            }
        }

        $categoryModel = new Category();
        $categories = $categoryModel->findAll();

        $this->view('admin/product-form', [
            'product' => $product,
            'categories' => $categories
        ]);
    }

    public function deleteProduct() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;

            $productModel = new Product();
            $success = $productModel->delete($id);

            if ($success) {
                $this->jsonResponse(['success' => true, 'message' => 'Product deleted successfully']);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Failed to delete product'], 500);
            }
        }
    }

    // Category CRUD
    public function categories() {
        $this->requireAdmin();

        $categoryModel = new Category();
        $categories = $categoryModel->getCategoryWithProductCount();

        $this->view('admin/categories', ['categories' => $categories]);
    }

    public function createCategory() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($name)) {
                $this->jsonResponse(['success' => false, 'message' => 'Name is required'], 400);
            }

            $categoryModel = new Category();
            $success = $categoryModel->create([
                'name' => $name,
                'description' => $description
            ]);

            if ($success) {

                $this->jsonResponse(['success' => true, 'message' => 'Category created successfully']);

                $this->redirect('admin/categories');
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Failed to create category'], 500);
            }
        }

        $this->view('admin/category-form');
    }

    public function editCategory($id) {
        $this->requireAdmin();

        $categoryModel = new Category();
        $category = $categoryModel->findById($id);

        if (!$category) {
            $this->redirect('admin/categories');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($name)) {
                $this->jsonResponse(['success' => false, 'message' => 'Name is required'], 400);
            }

            $success = $categoryModel->update($id, [
                'name' => $name,
                'description' => $description
            ]);

            if ($success) {
                $this->jsonResponse(['success' => true, 'message' => 'Category updated successfully']);

                $this->redirect('admin/categories');
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Failed to update category'], 500);
            }
        }

        $this->view('admin/category-form', ['category' => $category]);
    }

    public function deleteCategory() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;

            $categoryModel = new Category();
            $success = $categoryModel->delete($id);

            if ($success) {
                $this->jsonResponse(['success' => true, 'message' => 'Category deleted successfully']);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Failed to delete category'], 500);
            }
        }
    }
}

