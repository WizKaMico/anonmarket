<?php

require_once "./controllers/ProductController.php";
$controller = new ProductController();
$controller->addProduct();
$controller->editProduct();
$controller->deleteProduct();
$controller->addProductImage();
$products = $controller->getUserProducts();

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Referrer-Policy: no-referrer");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdn.datatables.net https://kit.fontawesome.com https://cdnjs.cloudflare.com; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://code.jquery.com https://cdn.datatables.net https://kit.fontawesome.com; img-src 'self' data:; object-src 'none'; frame-ancestors 'none';");




if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANONMARKET | DASHBOARD</title>
    <link rel="icon" href="./assets/image/favicon/icon.png" type="image/png" title="ANONMARKET">
    <link rel="stylesheet" href="./assets/css/dashboard.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <meta name="referrer" content="no-referrer">
    <meta name="autocomplete" content="off">
    <script src="./assets/js/dashboard.js"></script>

</head>
<body>

    <div class="sidebar">
        <h2>ANONMARKET</h2>
        <a href="#">Overview</a>
        <a href="#">Wallet</a>
        <a href="#">Settings</a>
        <a class="logout-link" href="./logout.php" style="color:white;">Logout</a>
    </div>

    <div class="main">
        <div class="header">
            Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>
        </div>

        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('tab1')">Overview</button>
            <button class="tab-btn" onclick="showTab('tab2')">Wallet Info</button>
            <button class="tab-btn" onclick="showTab('tab3')">Security</button>
        </div>

        <div id="tab1" class="tab-content active">
            <h3>Dashboard Overview</h3>
            <p>This is your main dashboard area.</p>
              <div class="card-container">
               <div class="card w-100">
                    <div class="card-body">
                        <h4 class="card-title mb-3">My Product</h4>

                        <button class="btn btn-primary mb-3" id="addProduct" data-bs-toggle="modal" data-bs-target="#addModal">Add Product</button>

                        <div class="table-responsive">
                            <table id="productTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Category</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($products)): ?>
                                    <?php foreach ($products as $index => $product): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($product['name']) ?></td>
                                            <td><?= htmlspecialchars($product['price']) ?></td>
                                            <td><?= htmlspecialchars($product['quantity']) ?></td>
                                            <td><?= htmlspecialchars($product['category']) ?></td>
                                            <td>
                                                <button id="editProduct" class="btn btn-sm btn-warning editBtn" 
                                                data-id="<?= $product['id'] ?>"
                                                data-name="<?= htmlspecialchars($product['name']) ?>"
                                                data-price="<?= $product['price'] ?>"
                                                data-quantity="<?= $product['quantity'] ?>"
                                                data-category="<?= htmlspecialchars($product['category']) ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal">Edit
                                               </button>
                                               <button id="addUpdateProductImage" class="btn btn-sm btn-warning editAddBtnImage" 
                                                data-id="<?= $product['id'] ?>"
                                                data-product_image="<?= $product['product_image'] ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editAddImageModal">Image 
                                               </button>
                                                <button id="deleteProduct" class="btn btn-sm btn-danger deleteBtn" 
                                                        data-id="<?= $product['id'] ?>"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal">Delete
                                                </button>
                                            </td>
                                            <?php include('./views/modal/dashboard_specific_edit_delete_modal.php'); ?>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="tab2" class="tab-content">
            <h3>Wallet Information</h3>
            <p>Wallet Address : <?php echo htmlspecialchars($_SESSION['user']['wallet_address']); ?></p>
            <p>Private Key Address : <?php echo htmlspecialchars($_SESSION['user']['private_key_base58']); ?></p>
        </div>

        <div id="tab3" class="tab-content">
            <h3>Security Settings</h3>
            <p>Update keys, passwords, or enable 2FA here.</p>
        </div>
    </div>
<?php include('./views/modal/dashboard_general_modal.php'); ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery & DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
 document.addEventListener("DOMContentLoaded", function () {
    $('#productTable').DataTable({
        language: {
            emptyTable: "No products found."
        }
    });

    // Fill Edit Modal
    $('.editBtn').on('click', function () {
        $('#edit-id').val($(this).data('id'));
        $('#edit-name').val($(this).data('name'));
        $('#edit-price').val($(this).data('price'));
        $('#edit-quantity').val($(this).data('quantity'));
        $('#edit-category').val($(this).data('category'));
    });

   $(document).on('click', '.editAddBtnImage', function () {
        $('#image-id').val($(this).data('id'));
        $('#image-product_image').val($(this).data('product_image'));
    });


    // Fill Delete Modal
    $('.deleteBtn').on('click', function () {
        $('#delete-id').val($(this).data('id'));
    });
});
</script>
</body>
</html>
