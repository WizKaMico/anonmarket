<?php
require_once "config/database.php";


class User {
    private $conn;
    private $table = "anonmarket_users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }

        return false;
    }

    public function register($username, $hashed, $password, $pmnemonic, $pwalletAddress, $pphantomPrivateKey, $pprivateKey) {
       
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
    
            $query = "INSERT INTO " . $this->table . " (username, password, unhashed, mnemonic_phrase, wallet_address, private_key_base58, private_key_hex) 
                    VALUES (:username, :password, :unhashed, :mnemonic, :wallet_address, :phantom_private_key, :private_key)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":password", $hashed);
            $stmt->bindParam(":unhashed", $password);
            $stmt->bindParam(":mnemonic", $pmnemonic);
            $stmt->bindParam(":wallet_address", $pwalletAddress);
            $stmt->bindParam(":phantom_private_key", $pphantomPrivateKey);
            $stmt->bindParam(":private_key", $pprivateKey);

            if ($stmt->execute()) {
                return true;
            }
        }
        return false;
    }
    

}
