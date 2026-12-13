<?php
require_once __DIR__ . '/../config.example/database.php';

class Contact {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO contact_messages (name, email, subject, message, status) 
            VALUES (?, ?, ?, ?, 'unread')
        ");
        return $stmt->execute([
            $data['user_id'] ?? null,
            $data['name'], 
            $data['email'], 
            $data['subject'] ?? null, 
            $data['message']
        ]);
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUnread() {
        $stmt = $this->pdo->prepare("SELECT * FROM contact_messages WHERE status = 'unread' ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function markAsRead($id) {
        $stmt = $this->pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function markAsReplied($id) {
        $stmt = $this->pdo->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>