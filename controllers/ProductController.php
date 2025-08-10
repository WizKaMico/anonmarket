<?php 

require_once "./models/Product.php";

class ProductController {

    public function getUserProducts() {
        if (!isset($_SESSION['user']['user_id'])) {
            header("Location: ?page=Login");
            exit();
        }

        $userId = $_SESSION['user']['user_id'];
        $productModel = new Product();

        return $productModel->getUserProducts($userId); // ✅ just return
    }


    public function addProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addProduct'])) {
            $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_STRING);
            $price = filter_input(INPUT_POST, "price", FILTER_SANITIZE_STRING);
            $quantity = filter_input(INPUT_POST, "quantity", FILTER_SANITIZE_STRING);
            $category = filter_input(INPUT_POST, "category", FILTER_SANITIZE_STRING);

            if (!isset($_SESSION['user']['user_id'])) {
                header("Location: ?page=Login");
                exit();
            }

            $userId = $_SESSION['user']['user_id'];
            $productModel = new Product();
            $productModel->addProduct($userId, $name, $price, $quantity, $category);

            // ✅ Redirect after POST
            header("Location: ?page=dashboard");
            exit();
        }
    }

    public function editProduct() {
         if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editProduct'])) {
            $id = filter_input(INPUT_POST, "id", FILTER_SANITIZE_NUMBER_INT);
            $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_STRING);
            $price = filter_input(INPUT_POST, "price", FILTER_SANITIZE_STRING);
            $quantity = filter_input(INPUT_POST, "quantity", FILTER_SANITIZE_STRING);
            $category = filter_input(INPUT_POST, "category", FILTER_SANITIZE_STRING);

            if (!isset($_SESSION['user']['user_id'])) {
                header("Location: ?page=Login");
                exit();
            }

            $userId = $_SESSION['user']['user_id'];
            $productModel = new Product();
            $productModel->editProduct($id, $userId, $name, $price, $quantity, $category);

            // ✅ Redirect after POST
            header("Location: ?page=dashboard");
            exit();
         }
    }

    public function deleteProduct() {
         if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deleteProduct'])) {
             $id = filter_input(INPUT_POST, "id", FILTER_SANITIZE_NUMBER_INT);

            if (!isset($_SESSION['user']['user_id'])) {
                header("Location: ?page=Login");
                exit();
            }

            $userId = $_SESSION['user']['user_id'];
            $productModel = new Product();
            $productModel->deleteProduct($id, $userId);

            // ✅ Redirect after POST
            header("Location: ?page=dashboard");
            exit();
         }
    }

   public function addProductImage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addUpdateProductImage'])) {
            $id = filter_input(INPUT_POST, "id", FILTER_SANITIZE_NUMBER_INT);
            $product_image = $_FILES['image'] ?? null;

            if (!isset($_SESSION['user']['user_id'])) {
                header("Location: ?page=Login");
                exit();
            }

            if ($product_image && $product_image['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($product_image['type'], $allowedTypes)) {
                    header("Location: ?page=dashboard&message=invalid_type");
                    exit();
                }

                $ext = pathinfo($product_image['name'], PATHINFO_EXTENSION);
                $newFilename = uniqid('product_', true) . "." . $ext;

                $uploadDir = __DIR__ . "/../uploads/products/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $destination = $uploadDir . $newFilename;

                if (move_uploaded_file($product_image['tmp_name'], $destination)) {
                  
                    $userId = $_SESSION['user']['user_id'];
                    $productModel = new Product();
                    $product = $productModel->addProductImage($id, $userId, $newFilename);
                    if($product) {
                    header("Location: ?page=dashboard&message=success");
                    exit();
                    } else {
                    header("Location: ?page=dashboard&message=error&product_id=" . $userId . "&image=" . $newFilename);
                    exit();
                    }

                } else {
                    header("Location: ?page=dashboard&message=upload_failed");
                    exit();
                }
            } else {
                header("Location: ?page=dashboard&message=no_file");
                exit();
            }
        }
    }



}

?>
