<?php
class Article {
    private $db;
    public function __construct($db) {
        $this->db = $db;
    }

    public function getLatest($limit = 4) {
        $limit = (int)$limit;
        $sql = "SELECT * FROM articles ORDER BY created_at DESC LIMIT $limit";
        $stmt = $this->db->query($sql);
        if ($stmt) return $stmt->fetchAll(PDO::FETCH_ASSOC);
        return [];
    }

    public function getById($id) {
        $sql = "SELECT * FROM articles WHERE id = :id";
        $stmt = $this->db->query($sql, ['id' => $id]);
        if ($stmt) return $stmt->fetch(PDO::FETCH_ASSOC);
        return null;
    }

    public function getBySlug($slug) {
        $sql = "SELECT * FROM articles WHERE slug = :slug";
        $stmt = $this->db->query($sql, ['slug' => $slug]);
        if ($stmt) return $stmt->fetch(PDO::FETCH_ASSOC);
        return null;
    }
    public function getAll($limit = 10, $offset = 0) {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT * FROM articles ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $this->db->query($sql);
        if ($stmt) return $stmt->fetchAll(PDO::FETCH_ASSOC);
        return [];
    }

    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM articles";
        $stmt = $this->db->query($sql);
        if ($stmt) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        }
        return 0;
    }

    public function create($data) {
        $sql = "INSERT INTO articles (title, slug, image, content, created_at) VALUES (:title, :slug, :image, :content, NOW())";
        return $this->db->query($sql, [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'image' => $data['image'],
            'content' => $data['content']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE articles SET title = :title, slug = :slug, image = :image, content = :content WHERE id = :id";
        return $this->db->query($sql, [
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'image' => $data['image'],
            'content' => $data['content']
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM articles WHERE id = :id";
        return $this->db->query($sql, ['id' => $id]);
    }
}
