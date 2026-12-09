<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController
{
    // Danh sách + lọc theo danh mục
    public function index(): void
    {
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $categories = Category::all();
        $products   = Product::all($categoryId ?: null);
        $this->render('products/index', compact('categories', 'products', 'categoryId'));
    }

    // Hiển thị form thêm (dropdown lấy từ bảng categories)
    public function create(): void
    {
        $categories = Category::all();
        $errors = $_SESSION['errors'] ?? [];
        $old    = $_SESSION['old'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);
        $this->render('products/create', compact('categories', 'errors', 'old'));
    }

    // Xử lý lưu sản phẩm
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?action=create');
        }

        $name       = trim($_POST['name'] ?? '');
        $price      = $_POST['price'] ?? '';
        $quantity   = $_POST['quantity'] ?? '';
        $categoryId = (int)($_POST['category_id'] ?? 0);

        $errors = [];
        if ($name === '')                                  $errors[] = 'Tên sản phẩm không được để trống.';
        if (!is_numeric($price) || $price < 0)             $errors[] = 'Giá phải là số không âm.';
        if (!ctype_digit((string)$quantity))               $errors[] = 'Số lượng phải là số nguyên không âm.';
        if (!Category::exists($categoryId))                $errors[] = 'Danh mục không hợp lệ.';

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $_POST;
            $this->redirect('index.php?action=create');
        }

        Product::create($name, (float)$price, (int)$quantity, $categoryId);
        $_SESSION['success'] = 'Đã thêm sản phẩm.';
        $this->redirect('index.php');
    }

    // Xóa sản phẩm (chỉ nhận POST)
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Product::delete((int)($_POST['id'] ?? 0));
            $_SESSION['success'] = 'Đã xóa sản phẩm.';
        }
        $this->redirect('index.php');
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . "/../views/$view.php";
        require __DIR__ . '/../views/layouts/footer.php';
    }

    private function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
}
