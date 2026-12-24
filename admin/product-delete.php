<?php
    require_once '../model/connect.php';
    $idProduct = isset($_GET['idProducts']) ? (int)$_GET['idProducts'] : 0;
    if ($idProduct > 0) {
        $result = mysqli_query($conn, "DELETE FROM products WHERE id = " . $idProduct);
        header('Location: product-list.php?' . ($result ? 'ps=success' : 'pf=fail'));
        exit();
    }
    header('Location: product-list.php?pf=fail');
    exit();
?>
