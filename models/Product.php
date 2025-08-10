<?php
require_once "./config/database.php";

class Product {
    private $conn;
    private $table = "anonmarket_product";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getUserProducts($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC); // returns [] if empty
    }

    public function addProduct($userId, $name, $price, $quantity, $category) {
        if (empty($name) || empty($price) || empty($quantity) || empty($category)) {
            return false;
        }

        $query = "INSERT INTO " . $this->table . " (user_id, name, price, quantity, category)
                  VALUES (:user_id, :name, :price, :quantity, :category)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":quantity", $quantity);
        $stmt->bindParam(":category", $category);

        return $stmt->execute();
    }

    public function editProduct($id, $userId, $name, $price, $quantity, $category) {
        if (empty($id) || empty($userId) || empty($name) || empty($price) || empty($quantity) || empty($category)) {
            return false;
        }

        $query = "UPDATE " . $this->table . " SET name = :name, price = :price, quantity = :quantity, category = :category
                  WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":quantity", $quantity);
        $stmt->bindParam(":category", $category);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function deleteProduct($id, $userId) {
        if (empty($id) || empty($userId)) {
            return false;
        }

        $query = "DELETE FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);

        return $stmt->execute();

    }

    public function addProductImage($id, $userId, $newFilename) {
         if (empty($id) || empty($userId) || empty($newFilename)) {
            return false;
         }
     
        $query = "UPDATE " . $this->table . " SET product_image = :product_image WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
         $stmt->bindParam(":product_image", $newFilename, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);

        return $stmt->execute();


    }
}
