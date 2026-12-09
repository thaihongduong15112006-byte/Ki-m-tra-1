
<?php
require_once "models/Product.php";
require_once "models/Category.php";

class ProductController {
    private $product;
    private $category;

    public function __construct($db) {
        $this->product = new Product($db);
        $this->category = new Category($db);
    }

    public function index() {
        // Lấy danh sách danh mục
        $categories = $this->category->getAll();

        // Lọc sản phẩm theo danh mục
        $category_id = isset($_GET['category_id'])
            ? (int)$_GET['category_id'] : 0;

        $products = $this->product->getAll($category_id);

        // Thêm sản phẩm
        if (isset($_POST['add'])) {
            $name = trim($_POST['name'] ?? '');
            $price = $_POST['price'] ?? '';
            $quantity = $_POST['quantity'] ?? '';
            $category_id = (int)($_POST['category_id'] ?? 0);

            if (
                $name !== '' &&
                is_numeric($price) && $price >= 0 &&
                filter_var($quantity, FILTER_VALIDATE_INT) !== false &&
                $quantity >= 0 &&
                $category_id > 0
            ) {
                $this->product->add(
                    $name,
                    $price,
                    $quantity,
                    $category_id
                );

                header("Location: index.php");
                exit;
            } else {
                $error = "Vui lòng nhập đầy đủ thông tin hợp lệ!";
            }
        }

        // Xóa sản phẩm
        if (isset($_POST['delete'])) {
            $id = (int)$_POST['id'];

            if ($id > 0) {
                $this->product->delete($id);
            }

            header("Location: index.php");
            exit;
        }

        // Gọi View
        require "views/products/index.php";
    }
}
?>
