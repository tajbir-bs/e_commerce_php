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

    public function downloadProductsCsv() {
        $this->requireAdmin();

        $productModel = new Product();
        $products = $productModel->getProductsWithCategory();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="products' . '.csv"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['id', 'name', 'description', 'price', 'stock', 'category']);

        foreach ($products as $product) {
            fputcsv($output, [
                $product['id'],
                $product['name'],
                $product['description'],
                $product['price'],
                $product['stock'],
                $product['category_name']
            ]);
        }

        fclose($output);
        exit;
    }

    public function uploadProductsCsv() {
        $this->requireAdmin();


        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->jsonResponse(['success' => false, 'message' => 'No file uploaded or upload error occurred'], 400);
        }

        $file = $_FILES['csv_file'];

        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($fileExt !== 'csv') {
            $this->jsonResponse(['success' => false, 'message' => 'Only CSV files are allowed'], 400);
        }

        $handle = fopen($file['tmp_name'], 'r');
        if ($handle === false) {
            $this->jsonResponse(['success' => false, 'message' => 'Failed to open CSV file'], 500);
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            $this->jsonResponse(['success' => false, 'message' => 'CSV file is empty'], 400);
        }

        $requiredColumns = ['name', 'price', 'stock', 'category'];
        $optionalColumns = ['description'];
        $allowedColumns = array_merge($requiredColumns, $optionalColumns);

        $missingColumns = array_diff($requiredColumns, $header);
        if (!empty($missingColumns)) {
            fclose($handle);
            $this->jsonResponse([
                'success' => false,
                'message' => 'Missing required columns: ' . implode(', ', $missingColumns)
            ], 400);
        }

        $extraColumns = array_diff($header, $allowedColumns);
        if (!empty($extraColumns)) {
            fclose($handle);
            $this->jsonResponse([
                'success' => false,
                'message' => 'Unexpected columns found: ' . implode(', ', $extraColumns) . '. Allowed columns: '
                    . implode(', ', $allowedColumns)
            ], 400);
        }

        $columnMap = array_flip($header);

        $productModel = new Product();
        $categoryModel = new Category();

        $categories = $categoryModel->findAll();

        $categoryMap = [];
        foreach ($categories as $category) {
            $categoryMap[strtolower($category['name'])] = $category['id'];
        }

        $errors = [];
        $successCount = 0;
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if (empty(array_filter($row))) {
                continue;
            }

            if (count($row) !== count($header)) {
                $errors[] = "Row $rowNumber: Column count mismatch";
                continue;
            }

            $name = isset($columnMap['name']) ? trim($row[$columnMap['name']]) : '';
            $description = isset($columnMap['description']) ? trim($row[$columnMap['description']]) : '';
            $price = isset($columnMap['price']) ? trim($row[$columnMap['price']]) : '';
            $stock = isset($columnMap['stock']) ? trim($row[$columnMap['stock']]) : '';
            $categoryName = isset($columnMap['category']) ? trim($row[$columnMap['category']]) : '';

            $rowErrors = [];

            if (empty($name)) {
                $rowErrors[] = "name is required";
            }

            if (!is_numeric($price) || $price <= 0) {
                $rowErrors[] = "price must be a positive number";
            }

            if (!is_numeric($stock) || $stock < 0 || $stock != (int)$stock) {
                $rowErrors[] = "stock must be a non-negative integer";
            }

            if (empty($categoryName)) {
                $rowErrors[] = "category is required";
            } elseif (!isset($categoryMap[strtolower($categoryName)])) {
                $rowErrors[] = "category '$categoryName' does not exist";
            }

            if (!empty($rowErrors)) {
                $errors[] = "Row $rowNumber: " . implode(', ', $rowErrors);
                continue;
            }

            $categoryId = $categoryMap[strtolower($categoryName)];

            $success = $productModel->create([
                'name' => $name,
                'description' => $description,
                'price' => (float)$price,
                'stock' => (int)$stock,
                'category_id' => (int)$categoryId,
                'image' => 'default.jpg'
            ]);

            if ($success) {
                $successCount++;
            } else {
                $errors[] = "Row $rowNumber: Failed to insert product";
            }
        }

        fclose($handle);

        if ($successCount > 0 && empty($errors)) {
            $this->jsonResponse([
                'success' => true,
                'message' => "Successfully imported $successCount product(s)"
            ]);
        } elseif ($successCount > 0 && !empty($errors)) {
            $this->jsonResponse([
                'success' => true,
                'message' => "Imported $successCount product(s) with " . count($errors) . " error(s)",
                'errors' => $errors
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to import products',
                'errors' => $errors
            ], 400);
        }
    }

}

