<?php
require_once('../model/connect.php');
$noimage = isset($_GET['notimage']) ? 'Vui lòng chọn hình ảnh hợp lệ!' : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thêm sản phẩm | MyLiShop Admin</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/custom-admin.css">
</head>
<body>
    <div id="wrapper">
        <?php include 'header.php'; ?>
        <main id="page-wrapper">
            <div class="page-heading">
                <div>
                    <h1>Thêm sản phẩm</h1>
                    <p>Tạo sản phẩm mới và cập nhật vào cửa hàng.</p>
                </div>
                <a href="product-list.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Danh sách sản phẩm</a>
            </div>
            <?php if ($noimage): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($noimage) ?>
                </div>
            <?php endif; ?>
            <div class="admin-card">
                <h3 class="admin-card-title"><i class="fa fa-cube"></i> Thông tin sản phẩm</h3>
                <form action="productadd-back.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="form-group">
                                <label for="txtName">Tên sản phẩm <span class="text-danger">*</span></label>
                                <input id="txtName" type="text" class="form-control" name="txtName" placeholder="Ví dụ: Áo thun basic" required>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="category">Danh mục sản phẩm</label>
                                <select id="category" class="form-control" name="category" required>
                                    <?php $result = mysqli_query($conn, "SELECT * FROM categories");
                                    if ($result) {
                                        while ($row = mysqli_fetch_assoc($result)) { ?>
                                            <option value="<?= htmlspecialchars($row['id']) ?>"><?= htmlspecialchars($row['name']) ?></option>
                                        <?php }} ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Giá sản phẩm (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="txtPrice" placeholder="Nhập giá bán" min="0" required>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Phần trăm giảm giá (%)</label>
                                <input type="number" class="form-control" name="txtSalePrice" value="0" min="0" max="100">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Số lượng sản phẩm <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="txtNumber" placeholder="Nhập số lượng" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh sản phẩm <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="FileImage" accept="image/*" required>
                        <p class="help-text">Chọn ảnh định dạng JPG, PNG hoặc GIF.</p>
                    </div>
                    <div class="form-group">
                        <label>Từ khóa tìm kiếm</label>
                        <input type="text" class="form-control" name="txtKeyword" placeholder="Nhập từ khóa, cách nhau bằng dấu phẩy">
                    </div>
                    <div class="form-group">
                        <label>Mô tả sản phẩm</label>
                        <textarea class="form-control" rows="4" name="txtDescript" placeholder="Mô tả thông tin sản phẩm..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="addProduct" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm sản phẩm</button>
                        <button type="reset" class="btn btn-default"><i class="fa fa-refresh"></i> Nhập lại</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>
</html>
