<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function register($fullName, $email, $password) {
        // Check if email exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return false; // Email already exists
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$fullName, $email, $hashedPassword]);
    }

    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateProfile($id, $full_name, $age, $phone, $address) {
        $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, age = ?, phone = ?, address = ? WHERE id = ?");
        return $stmt->execute([$full_name, $age, $phone, $address, $id]);
    }

    public function addBalance($id, $amount) {
        $stmt = $this->pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        return $stmt->execute([$amount, $id]);
    }

    public function deductBalance($id, $amount) {
        $stmt = $this->pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        return $stmt->execute([$amount, $id]);
    }

    public function logTransaction($user_id, $amount, $type, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO transactions (user_id, amount, type, description) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $amount, $type, $description]);
    }

    public function getTransactionsByUser($user_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
}
?>
