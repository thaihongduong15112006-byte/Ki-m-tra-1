
<?php
class Product {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Hiển thị sản phẩm và tên danh mục
    public function getAll($category_id = 0) {
        $sql = "SELECT products.*, categories.name AS category_name
                FROM products
                JOIN categories
                ON products.category_id = categories.id";

        if ($category_id > 0) {
            $sql .= " WHERE products.category_id = :category_id";
        }

        $sql .= " ORDER BY products.id DESC";

        $stmt = $this->conn->prepare($sql);

        if ($category_id > 0) {
            $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm
    public function add($name, $price, $quantity, $category_id) {
        $sql = "INSERT INTO products
                (name, price, quantity, category_id)
                VALUES (:name, :price, :quantity, :category_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':quantity' => $quantity,
            ':category_id' => $category_id
        ]);
    }

    // Xóa sản phẩm
    public function delete($id) {
        $sql = "DELETE FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
?>
