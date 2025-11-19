<?php
class Cart extends Model {
    protected $table = 'cart';

    public function getCartItems($userId) {
        $sql = "SELECT c.*, p.name, p.price, p.image, p.stock, (c.quantity * p.price) as subtotal 
                FROM cart c 
                INNER JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function addToCart($userId, $productId, $quantity = 1) {
        // Check if item already exists in cart
        $sql = "SELECT * FROM cart WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update quantity
            $sql = "UPDATE cart SET quantity = quantity + :quantity 
                    WHERE user_id = :user_id AND product_id = :product_id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        } else {
            return $this->create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }
    }

    public function updateQuantity($userId, $productId, $quantity) {
        $sql = "UPDATE cart SET quantity = :quantity 
                WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }

    public function removeItem($userId, $productId) {
        $sql = "DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
    }

    public function clearCart($userId) {
        $sql = "DELETE FROM cart WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['user_id' => $userId]);
    }

    public function getCartTotal($userId) {
        $sql = "SELECT SUM(c.quantity * p.price) as total 
                FROM cart c 
                INNER JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function getCartCount($userId) {
        $sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
}

