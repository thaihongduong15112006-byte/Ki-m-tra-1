<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="text-center text-primary mb-4">
        QUẢN LÝ SẢN PHẨM
    </h2>
    <!-- Form thêm sản phẩm -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Thêm sản phẩm mới
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm</label>
                    <input type="text" name="name"
                           class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Giá sản phẩm</label>
                    <input type="number" name="price"
                           class="form-control" min="0"
                           step="0.01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số lượng</label>
                    <input type="number" name="quantity"
                           class="form-control" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Danh mục</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="add"
                        class="btn btn-success">
                    Thêm sản phẩm
                </button>
            </form>
        </div>
    </div>
    <!-- Form lọc sản phẩm -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Lọc theo danh mục</label>
                    <select name="category_id" class="form-select">
                        <option value="0">Tất cả danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mt-3">
                    <button type="submit" class="btn btn-primary">
                        Lọc sản phẩm
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Bảng danh sách sản phẩm -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Danh sách sản phẩm
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Danh mục</th>
                        <th>Chức năng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $row): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td>
                                    <?= htmlspecialchars($row['name']) ?>
                                </td>
                                <td>
                                    <?= number_format($row['price']) ?> VNĐ
                                </td>
                                <td><?= $row['quantity'] ?></td>
                                <td>
                                    <?= htmlspecialchars($row['category_name']) ?>
                                </td>
                                <td>
                                    <form method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                        <input type="hidden" name="id"
                                               value="<?= $row['id'] ?>">
                                        <button type="submit" name="delete"
                                                class="btn btn-danger btn-sm">
                                            Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Không có sản phẩm nào!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>