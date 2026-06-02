<?php
session_start();
include 'config.php';

// ดึงข้อมูลสินค้าทั้งหมด
$query = mysqli_query($conn, "SELECT * FROM products");
$rows = mysqli_num_rows($query);

$result = [
    'id' => '',
    'product_name' => '',
    'price' => '',
    'detail' => '',
    'product_image' => ''
];
// ตรวจสอบว่ามี id ส่งมาหรือไม่
if (!empty($_GET['id'])) {

    // ป้องกัน SQL Injection
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // ดึงข้อมูลสินค้าตาม id
    $query_product = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");

    // นับจำนวนข้อมูล
    $row_product = mysqli_num_rows($query_product);

    // ถ้าไม่มีข้อมูล
    if ($row_product == 0) {
        header('Location: ' . $base_url . '/index.php');
        exit();
    }

    // แปลงข้อมูลเป็น array
    $result = mysqli_fetch_assoc($query_product);

}
?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Product</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="bg-body-tertiary">
 <?php include 'include/menu.php'; ?>

        <div class="container" style="margin-top: 30px;">

        <?php if (!empty($_SESSION['message'])) { ?>

            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <?php unset($_SESSION['message']); ?>
        <?php } ?>

    <div class="container mt-4">

        <h4>Home - Manage - Product</h4>

        <div class="row g-5">
            <div class="col-md-8 col-sm-12">

               <form action="<?php echo $base_url; ?>product-form.php" method="post" enctype="multipart/form-data"> 
                <input type="hidden" name="id" value="<?php echo $result['id']; ?>">

                    <div class="row g-3 mb-3">

                        <div class="col-sm-6">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" value="<?php echo $result['product_name'];?>">
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label">Price</label>
                            <input type="text" name="price" class="form-control" value="<?php echo $result['price'];?> ">
                        </div>

                        <div class="col-sm-6">
                            <?php if(!empty($result['profile_image'])): ?>
                                <div>
                                    <img src="<?php echo $base_url; ?>/upload_image/<?php echo $result['profile_image']; ?>" width="100">
                                </div>
                            <?php endif; ?>
                            <label class="form-label">Image</label>
                            <input type="file" name="profile_image" class="form-control" accept="image/png, image/jpg, image/jpeg">
                        </div>

                        <div class="col-sm-12">
                            <label class="form-label">Detail</label>
                            <textarea name="detail" class="form-control" rows="3"><?php echo $result['detail'];?></textarea>
                        </div>

                    </div>
                    <?php if(empty($result['id'])): ?>
                    <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i>Create</button>
                    <?php else: ?>
                    <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i>Update</button>
                    <?php endif; ?>   
                    <a role="button" class="btn btn-scondery" href="<?php echo $base_url; ?>/index.php"><i class="fa-solid fa-arrow-rotate-left me-1"></i>Cancel</a>
                    <hr class="my-4">

                </form>

            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <table class="table table-bordered border-info">
                    <thead>
                        <tr>
                            <th style="width:100px;">Image</th>
                            <th >Product_name</th>
                            <th style="width:200px;">Price</th>
                            <th style="width:200px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php if($rows > 0): ?>
                            <?php while($product = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td>
                            <?php if (!empty($product['profile_image'])) { ?>
                                <img src="<?php echo $base_url; ?>/upload_image/<?php echo $product['profile_image']; ?>" width="100">
                            <?php } else { ?>
                                <img src="<?php echo $base_url; ?>/assets/image/no-image.png" width="100">
                            <?php } ?>
                                </td>
                                <td><?php echo $product['product_name']; ?> 
                                <div>
                                    <small class="text-muted"><?php echo nl2br($product['detail']); ?>  </small>
                                </div>
                            </td>
                                <td><?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <a role="button" href="<?php echo $base_url; ?>/index.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-dark"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                    <a onclick="return confirm('แน่ใจหรอที่จะลบ?');" role="button" href="<?php echo $base_url; ?>/product-delete.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-danger"><i class="fa-solid fa-trash me-1"></i>delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                        
                        <tr>
                            <td colspan="4"><h4 class="text-center text-danger">ไม่มีรายการสินค้า</h4></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>