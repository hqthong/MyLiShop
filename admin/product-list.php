<?php
require_once("../model/connect.php");
$messages = [];
if (isset($_GET['ps'])) $messages[] = ['success','Bạn đã xóa sản phẩm thành công!'];
if (isset($_GET['pf'])) $messages[] = ['danger','Không thể xóa sản phẩm!'];
if (isset($_GET['addps'])) $messages[] = ['success','Bạn đã thêm sản phẩm thành công!'];
if (isset($_GET['addpf'])) $messages[] = ['danger','Thêm sản phẩm thất bại!'];
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Danh sách sản phẩm | MyLiShop Admin</title>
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
                        <h1>Danh sách sản phẩm</h1>
                        <p>Quản lý, chỉnh sửa và theo dõi sản phẩm trong cửa hàng.</p>
                    </div>
                    <a href="product-add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm sản phẩm</a>
                </div>
                <?php foreach ($messages as $message): ?>
                    <div class="alert alert-<?= $message[0] ?>"><?= htmlspecialchars($message[1]) ?></div>
                <?php endforeach; ?>
                <section class="admin-card table-card">
                    <div class="table-toolbar">
                        <h3><i class="fa fa-list-ul"></i> Tất cả sản phẩm</h3>
                        <span class="text-muted">Danh sách mới nhất trước</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã</th>
                                    <th>Sản phẩm</th>
                                    <th>Danh mục</th>
                                    <th>Hình ảnh</th>
                                    <th>Giá bán</th>
                                    <th>Giảm giá</th>
                                    <th>Tình trạng</th>
                                    <th class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM products ORDER BY id DESC";
                                $result = mysqli_query($conn, $sql);
                                if ($result && mysqli_num_rows($result) > 0):
                                    while ($row = mysqli_fetch_assoc($result)):
                                        $thumbImage = empty($row['image']) ? '' : '../' . $row['image'];
                                        $available = !isset($row['status']) || (int)$row['status'] === 0;
                                ?>
                                    <tr>
                                        <td>#<?= htmlspecialchars($row['id']) ?></td>
                                        <td><span class="product-name"><?= htmlspecialchars($row['name']) ?></span></td>
                                        <td><?= htmlspecialchars($row['category_id']) ?></td>
                                        <td><?php if ($thumbImage): ?><img class="product-thumb" src="<?= htmlspecialchars($thumbImage) ?>" alt="<?= htmlspecialchars($row['name']) ?>"><?php else: ?><span class="text-muted">Chưa có ảnh</span><?php endif; ?></td>
                                        <td class="product-price"><?= number_format((float)$row['price'],0,',','.') ?>₫</td>
                                        <td><?= htmlspecialchars($row['saleprice']) ?>%</td>
                                        <td><span class="status-pill <?= $available ? '' : 'out' ?>"><?= $available ? 'Còn hàng' : 'Hết hàng' ?></span></td>
                                        <td class="text-center">
                                            <a class="action-btn action-edit" href="product-edit.php?idProduct=<?= urlencode($row['id']) ?>" title="Chỉnh sửa"><i class="fa fa-pencil"></i></a>
                                            <a class="action-btn action-delete" href="product-delete.php?idProducts=<?= urlencode($row['id']) ?>" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted" style="padding:35px">Chưa có sản phẩm nào trong hệ thống.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
        <script src="bower_components/jquery/dist/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </body>
</html>
