<?php
require_once("../model/connect.php");
$idProduct = isset($_GET['idProduct']) ? (int)$_GET['idProduct'] : 0;
if (isset($_GET['es'])) echo "<script>alert('Bạn đã sửa sản phẩm thành công!');</script>";
if (isset($_GET['ef'])) echo "<script>alert('Sửa sản phẩm thất bại!');</script>";
$productResult = mysqli_query($conn, "SELECT * FROM products WHERE id = " . $idProduct);
$product = $productResult ? mysqli_fetch_assoc($productResult) : null;
?>
<!DOCTYPE html>
<html lang="vi"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chỉnh sửa sản phẩm | MyLiShop Admin</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css"><link rel="stylesheet" href="dist/css/custom-admin.css">
</head>

<body>
    <div id="wrapper">
    <?php include 'header.php'; ?>
    <main id="page-wrapper">
    <?php if (!$product): ?>
    <div class="page-heading">
        <div>
            <h1>Không tìm thấy sản phẩm</h1>
            <p>Sản phẩm không tồn tại hoặc đã bị xóa.</p>
        </div>
    </div>
    <a href="product-list.php" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
    <?php else: ?>
    <div class="page-heading"><div><h1>Chỉnh sửa sản phẩm</h1><p>Cập nhật thông tin sản phẩm #<?= htmlspecialchars($product['id']) ?>.</p></div><a href="product-list.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Danh sách sản phẩm</a></div>
    <div class="admin-card">
        <h3 class="admin-card-title"><i class="fa fa-pencil"></i> Thông tin sản phẩm</h3>
        <form action="productedit-back.php?idProduct=<?= urlencode($product['id']) ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="image" value="<?= htmlspecialchars($product['image'] ?? '', ENT_QUOTES) ?>">
            <div class="row">
                <div class="col-sm-8">
                    <div class="form-group">
                        <label>Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="txtName" value="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Danh mục sản phẩm</label>
                        <select class="form-control" name="category" required>
                            <?php $categories = mysqli_query($conn, "SELECT * FROM categories"); if ($categories) { while ($category = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?= htmlspecialchars($category['id']) ?>" <?= ((int)$category['id'] === (int)$product['category_id']) ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option>
                            <?php }} ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Hình ảnh sản phẩm</label>
                <input type="file" class="form-control" name="FileImage" accept="image/*">
                <?php if (!empty($product['image'])): ?>
                    <img class="current-image" src="<?= htmlspecialchars('../'.$product['image']) ?>" alt="Ảnh hiện tại">
                    <p class="help-text">Ảnh hiện tại. Chọn ảnh mới nếu muốn thay đổi.</p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Mô tả sản phẩm</label>
                <textarea class="form-control" rows="4" name="txtDescript"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Giá sản phẩm (VNĐ)</label>
                        <input type="number" class="form-control" name="txtPrice" min="0" value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Phần trăm giảm giá (%)</label>
                        <input type="number" class="form-control" name="txtSalePrice" min="0" max="100" value="<?= htmlspecialchars($product['saleprice']) ?>">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Số lượng sản phẩm</label>
                        <input type="number" class="form-control" name="txtNumber" min="0" value="<?= htmlspecialchars($product['quantity']) ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Từ khóa tìm kiếm</label>
                <input class="form-control" name="txtKeyword" value="<?= htmlspecialchars($product['keyword'] ?? '', ENT_QUOTES) ?>">
            </div>
            <div class="form-group">
                <label class="control-label">Tình trạng sản phẩm</label>
                <div>
                    <label class="radio-inline"><input name="status" value="0" type="radio" <?= (int)$product['status'] === 0 ? 'checked' : '' ?>> Còn hàng</label>
                    <label class="radio-inline"><input name="status" value="1" type="radio" <?= (int)$product['status'] === 1 ? 'checked' : '' ?>> Hết hàng</label>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="editProduct" class="btn btn-primary"><i class="fa fa-save"></i> Lưu thay đổi</button>
                <a href="product-list.php" class="btn btn-default">Hủy</a>
            </div>
        </form>
    </div>
<?php endif; ?>
</main></div>
<script src="bower_components/jquery/dist/jquery.min.js"></script><script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body></html>
