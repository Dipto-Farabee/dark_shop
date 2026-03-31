<?php
class ProductModel extends Model {
    protected string $table = 'products';

    public function getFeatured(int $limit = 8): array {
        return DB::query('
            SELECT p.*, c.name as category_name,
                   COALESCE(AVG(r.rating), 0) as avg_rating,
                   COUNT(r.id) as review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_reviews r ON p.id = r.product_id
            WHERE p.status = "active"
            GROUP BY p.id ORDER BY p.created_at DESC LIMIT ?
        ', [$limit]);
    }

    public function search(string $q, ?int $categoryId = null, ?string $sort = 'newest', int $page = 1, int $perPage = 12): array {
        $where  = ['p.status = "active"'];
        $params = [];
        if ($q) {
            $where[] = '(p.title LIKE ? OR p.description LIKE ?)';
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
        }
        if ($categoryId) {
            $where[] = 'p.category_id = ?';
            $params[] = $categoryId;
        }
        $whereStr = implode(' AND ', $where);
        $orderBy  = match($sort) {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'popular'    => 'review_count DESC',
            default      => 'p.created_at DESC',
        };
        $offset = ($page - 1) * $perPage;
        $total  = DB::queryOne("SELECT COUNT(*) as cnt FROM products p WHERE {$whereStr}", $params)['cnt'] ?? 0;
        $rows   = DB::query("
            SELECT p.*, c.name as category_name,
                   COALESCE(AVG(r.rating), 0) as avg_rating,
                   COUNT(r.id) as review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_reviews r ON p.id = r.product_id
            WHERE {$whereStr} GROUP BY p.id ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}
        ", $params);
        return ['data' => $rows, 'total' => (int)$total, 'per_page' => $perPage, 'current_page' => $page, 'last_page' => (int)ceil($total / $perPage)];
    }

    public function getBySlug(string $slug): ?array {
        return DB::queryOne('
            SELECT p.*, c.name as category_name,
                   COALESCE(AVG(r.rating), 0) as avg_rating,
                   COUNT(r.id) as review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_reviews r ON p.id = r.product_id
            WHERE p.slug = ? AND p.status = "active"
            GROUP BY p.id LIMIT 1
        ', [$slug]);
    }

    public function getReviews(int $productId): array {
        return DB::query('
            SELECT r.*, u.name as user_name
            FROM product_reviews r JOIN users u ON r.user_id = u.id
            WHERE r.product_id = ? ORDER BY r.created_at DESC
        ', [$productId]);
    }

    public function getTags(int $productId): array {
        return DB::query('
            SELECT t.* FROM tags t
            JOIN product_tags pt ON t.id = pt.tag_id
            WHERE pt.product_id = ?
        ', [$productId]);
    }

    public function createWithTags(array $data, array $tagIds = []): int|string {
        $data['slug']       = Str::slug($data['title']);
        $data['created_at'] = date('Y-m-d H:i:s');
        $productId = $this->create($data);
        foreach ($tagIds as $tagId) {
            DB::insert('INSERT INTO product_tags (product_id, tag_id) VALUES (?, ?)', [$productId, $tagId]);
        }
        return $productId;
    }

    public function updateWithTags(int $id, array $data, array $tagIds = []): void {
        if (isset($data['title'])) $data['slug'] = Str::slug($data['title']);
        $this->update($id, $data);
        DB::execute('DELETE FROM product_tags WHERE product_id = ?', [$id]);
        foreach ($tagIds as $tagId) {
            DB::insert('INSERT INTO product_tags (product_id, tag_id) VALUES (?, ?)', [$id, $tagId]);
        }
    }

    public function addReview(int $productId, int $userId, int $rating, string $review): void {
        DB::execute('DELETE FROM product_reviews WHERE product_id = ? AND user_id = ?', [$productId, $userId]);
        DB::insert('INSERT INTO product_reviews (product_id, user_id, rating, review, created_at) VALUES (?, ?, ?, ?, NOW())',
            [$productId, $userId, $rating, $review]);
    }
}
