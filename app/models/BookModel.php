<?php
class BookModel extends BaseModel {
    protected string $table = 'books';

    public function getAllWithRelations(int $limit = 0, int $offset = 0, array $filters = []): array {
        $where = 'b.is_active = 1';
        $params = [];
        if (!empty($filters['category_id'])) { $where .= ' AND b.category_id = ?'; $params[] = $filters['category_id']; }
        if (!empty($filters['author_id']))   { $where .= ' AND b.author_id = ?';   $params[] = $filters['author_id']; }
        if (!empty($filters['search']))      { $where .= ' AND (b.title LIKE ? OR a.name LIKE ?)'; $params[] = '%'.$filters['search'].'%'; $params[] = '%'.$filters['search'].'%'; }
        if (!empty($filters['featured']))    { $where .= ' AND b.is_featured = 1'; }
        $orderBy = match($filters['sort'] ?? 'newest') {
            'price_asc'  => 'b.price ASC',
            'price_desc' => 'b.price DESC',
            'title'      => 'b.title ASC',
            'rating'     => 'b.rating DESC',
            default      => 'b.created_at DESC',
        };
        $sql = "SELECT b.*, a.name AS author_name, c.name AS category_name
                FROM books b
                JOIN authors a ON b.author_id = a.id
                JOIN categories c ON b.category_id = c.id
                WHERE {$where}
                ORDER BY {$orderBy}";
        if ($limit > 0) $sql .= " LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }

    public function getAllAdmin(): array {
        return $this->db->fetchAll(
            "SELECT b.*, a.name AS author_name, c.name AS category_name
             FROM books b JOIN authors a ON b.author_id=a.id JOIN categories c ON b.category_id=c.id
             ORDER BY b.created_at DESC"
        );
    }

    public function findBySlug(string $slug): array|false {
        return $this->db->fetch(
            "SELECT b.*, a.name AS author_name, a.bio AS author_bio, c.name AS category_name
             FROM books b JOIN authors a ON b.author_id=a.id JOIN categories c ON b.category_id=c.id
             WHERE b.slug = ? AND b.is_active=1", [$slug]
        );
    }

    public function countFiltered(array $filters = []): int {
        $where = 'b.is_active = 1';
        $params = [];
        if (!empty($filters['category_id'])) { $where .= ' AND b.category_id = ?'; $params[] = $filters['category_id']; }
        if (!empty($filters['search']))      { $where .= ' AND b.title LIKE ?';    $params[] = '%'.$filters['search'].'%'; }
        $row = $this->db->fetch("SELECT COUNT(*) AS cnt FROM books b JOIN authors a ON b.author_id=a.id WHERE {$where}", $params);
        return (int)($row['cnt'] ?? 0);
    }

    public function createWithSlug(array $data): int {
        $data['slug'] = $this->generateSlug($data['title']);
        $exists = $this->db->fetch("SELECT id FROM books WHERE slug = ?", [$data['slug']]);
        if ($exists) $data['slug'] .= '-' . time();
        return $this->create($data);
    }

    public function updateWithSlug(int $id, array $data): int {
        if (!empty($data['title'])) {
            $data['slug'] = $this->generateSlug($data['title']);
            $exists = $this->db->fetch("SELECT id FROM books WHERE slug = ? AND id != ?", [$data['slug'], $id]);
            if ($exists) $data['slug'] .= '-' . $id;
        }
        return $this->update($id, $data);
    }

    public function getFeatured(int $limit = 6): array {
        return $this->getAllWithRelations($limit, 0, ['featured' => true]);
    }
}

class CategoryModel extends BaseModel {
    protected string $table = 'categories';

    public function getAllActive(): array {
        return $this->db->fetchAll("SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order, name");
    }

    public function createWithSlug(array $data): int {
        $data['slug'] = $this->generateSlug($data['name']);
        return $this->create($data);
    }
}

class AuthorModel extends BaseModel {
    protected string $table = 'authors';

    public function getAllActive(): array {
        return $this->db->fetchAll("SELECT * FROM authors WHERE is_active=1 ORDER BY name");
    }
}

class NewsModel extends BaseModel {
    protected string $table = 'news';

    public function getPublished(int $limit = 0, int $offset = 0): array {
        $sql = "SELECT n.*, a.full_name AS admin_name FROM news n JOIN admins a ON n.admin_id=a.id WHERE n.is_published=1 ORDER BY n.published_at DESC";
        if ($limit > 0) $sql .= " LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql);
    }

    public function getAllAdmin(): array {
        return $this->db->fetchAll("SELECT n.*, a.full_name AS admin_name FROM news n JOIN admins a ON n.admin_id=a.id ORDER BY n.created_at DESC");
    }

    public function findBySlug(string $slug): array|false {
        $item = $this->db->fetch("SELECT n.*, a.full_name AS admin_name FROM news n JOIN admins a ON n.admin_id=a.id WHERE n.slug=? AND n.is_published=1", [$slug]);
        if ($item) $this->db->query("UPDATE news SET views_count = views_count+1 WHERE id=?", [$item['id']]);
        return $item;
    }

    public function createWithSlug(array $data): int {
        $data['slug'] = $this->generateSlug($data['title']);
        $exists = $this->db->fetch("SELECT id FROM news WHERE slug=?", [$data['slug']]);
        if ($exists) $data['slug'] .= '-' . time();
        return $this->create($data);
    }

    public function updateWithSlug(int $id, array $data): int {
        if (!empty($data['title'])) {
            $data['slug'] = $this->generateSlug($data['title']);
            $exists = $this->db->fetch("SELECT id FROM news WHERE slug=? AND id!=?", [$data['slug'], $id]);
            if ($exists) $data['slug'] .= '-' . $id;
        }
        return $this->update($id, $data);
    }
}

class GalleryModel extends BaseModel {
    protected string $table = 'gallery';

    public function getAllActive(): array {
        return $this->db->fetchAll("SELECT * FROM gallery WHERE is_active=1 ORDER BY album, sort_order, id DESC");
    }

    public function getAlbums(): array {
        return $this->db->fetchAll("SELECT DISTINCT album FROM gallery WHERE is_active=1 ORDER BY album");
    }

    public function getAllAdmin(): array {
        return $this->db->fetchAll("SELECT g.*, a.full_name AS admin_name FROM gallery g JOIN admins a ON g.admin_id=a.id ORDER BY g.created_at DESC");
    }
}

class UserModel extends BaseModel {
    protected string $table = 'users';

    public function findByEmail(string $email): array|false {
        return $this->db->fetch("SELECT * FROM users WHERE email=?", [$email]);
    }

    public function findByUsername(string $username): array|false {
        return $this->db->fetch("SELECT * FROM users WHERE username=?", [$username]);
    }

    public function getAllAdmin(): array {
        return $this->db->fetchAll("SELECT id, username, email, full_name, phone, role, is_active, created_at FROM users ORDER BY created_at DESC");
    }
}

class OrderModel extends BaseModel {
    protected string $table = 'orders';

    public function getAllAdmin(): array {
        return $this->db->fetchAll("SELECT * FROM orders ORDER BY created_at DESC");
    }

    public function getStats(): array {
        $stats = [];
        $stats['total']      = $this->db->fetch("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as sum FROM orders")   ?: ['cnt'=>0,'sum'=>0];
        $stats['new']        = $this->db->fetch("SELECT COUNT(*) as cnt FROM orders WHERE status='new'")                       ?: ['cnt'=>0];
        $stats['processing'] = $this->db->fetch("SELECT COUNT(*) as cnt FROM orders WHERE status='processing'")                ?: ['cnt'=>0];
        $stats['today']      = $this->db->fetch("SELECT COUNT(*) as cnt FROM orders WHERE DATE(created_at)=CURDATE()")         ?: ['cnt'=>0];
        return $stats;
    }

    /**
     * Створює замовлення з кошика. З браузера беремо лише ID книг і кількість,
     * а ціну та наявність перевіряємо в базі.
     *
     * @throws InvalidArgumentException якщо кошик не можна оформити
     */
    public function createFromCart(array $cartItems, array $customer): array {
        $quantities = [];
        foreach ($cartItems as $item) {
            $id  = is_array($item) ? filter_var($item['id'] ?? null, FILTER_VALIDATE_INT) : false;
            $qty = is_array($item) ? filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT) : false;
            if (!$id || !$qty || $id < 1 || $qty < 1 || $qty > 10000) {
                throw new InvalidArgumentException('Некоректні дані кошика');
            }
            $quantities[$id] = ($quantities[$id] ?? 0) + $qty;
        }

        $placeholders = implode(',', array_fill(0, count($quantities), '?'));
        $rows = $this->db->fetchAll(
            "SELECT id, title, price, stock_qty FROM books WHERE id IN ($placeholders) AND is_active=1",
            array_keys($quantities)
        );
        $books = array_column($rows, null, 'id');

        $total = 0;
        foreach ($quantities as $id => $qty) {
            if (!isset($books[$id])) {
                throw new InvalidArgumentException('Однієї з книг більше немає в продажу. Видаліть її з кошика');
            }
            if ($qty > $books[$id]['stock_qty']) {
                throw new InvalidArgumentException(
                    "«{$books[$id]['title']}»: у наявності {$books[$id]['stock_qty']} шт. Змініть кількість"
                );
            }
            $total += $books[$id]['price'] * $qty;
        }
        $total = round($total, 2);

        $orderNumber = 'ORD-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

        // Замовлення і його товари зберігаються разом або не зберігаються зовсім
        $pdo = $this->db->getConnection();
        $pdo->beginTransaction();
        try {
            $orderId = $this->db->insert('orders', $customer + [
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'status'       => 'new',
            ]);
            foreach ($quantities as $id => $qty) {
                $this->db->insert('order_items', [
                    'order_id' => $orderId,
                    'book_id'  => $id,
                    'quantity' => $qty,
                    'price'    => $books[$id]['price'],
                ]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return ['orderNumber' => $orderNumber, 'total' => $total];
    }

    public function updateStatus(int $id, string $status): int {
        return $this->update($id, ['status' => $status]);
    }

    public function getWithItems(int $id): array|false {
        $order = $this->findById($id);
        if (!$order) return false;
        $order['items'] = $this->db->fetchAll(
            "SELECT oi.*, b.title FROM order_items oi JOIN books b ON oi.book_id=b.id WHERE oi.order_id=?", [$id]
        );
        return $order;
    }
}

class AdminModel extends BaseModel {
    protected string $table = 'admins';

    public function findByUsername(string $username): array|false {
        return $this->db->fetch("SELECT * FROM admins WHERE username=?", [$username]);
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }

    public function getDashboardStats(): array {
        $db = $this->db;
        return [
            'books'         => $db->count('books'),
            'books_active'  => $db->count('books', 'is_active=1'),
            'users'         => $db->count('users'),
            'users_active'  => $db->count('users', 'is_active=1'),
            'orders'        => $db->count('orders'),
            'orders_new'    => $db->count('orders', "status='new'"),
            'news'          => $db->count('news'),
            'gallery'       => $db->count('gallery'),
            'reviews'       => $db->count('reviews'),
            'reviews_pending' => $db->count('reviews', 'is_approved=0'),
            'revenue'       => $db->fetch("SELECT COALESCE(SUM(total_amount),0) as t FROM orders WHERE status='delivered'")['t'] ?? 0,
            'revenue_month' => $db->fetch("SELECT COALESCE(SUM(total_amount),0) as t FROM orders WHERE status='delivered' AND MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")['t'] ?? 0,
            'orders_today'  => $db->count('orders', 'DATE(created_at)=CURDATE()'),
            'authors'       => $db->count('authors'),
            'categories'    => $db->count('categories'),
        ];
    }

    public function getRevenueByMonth(): array {
        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') as month,
                    DATE_FORMAT(created_at,'%b %Y') as label,
                    COUNT(*) as orders_count,
                    COALESCE(SUM(total_amount),0) as revenue
             FROM orders
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(created_at,'%Y-%m'), DATE_FORMAT(created_at,'%b %Y')
             ORDER BY month ASC"
        );
    }

    public function getOrdersByStatus(): array {
        return $this->db->fetchAll(
            "SELECT status, COUNT(*) as cnt FROM orders GROUP BY status ORDER BY cnt DESC"
        );
    }

    public function getTopBooks(): array {
        return $this->db->fetchAll(
            "SELECT b.title, b.price, COUNT(oi.id) as sold, COALESCE(SUM(oi.quantity),0) as qty
             FROM books b
             LEFT JOIN order_items oi ON b.id=oi.book_id
             GROUP BY b.id, b.title, b.price
             ORDER BY qty DESC
             LIMIT 5"
        );
    }

    public function getCategoryStats(): array {
        return $this->db->fetchAll(
            "SELECT c.name, COUNT(b.id) as book_count
             FROM categories c
             LEFT JOIN books b ON c.id=b.category_id AND b.is_active=1
             WHERE c.is_active=1
             GROUP BY c.id, c.name
             ORDER BY book_count DESC"
        );
    }

    public function getRecentActivity(): array {
        $orders  = $this->db->fetchAll("SELECT 'order' as type, order_number as label, total_amount as value, created_at FROM orders ORDER BY created_at DESC LIMIT 4");
        $reviews = $this->db->fetchAll("SELECT 'review' as type, CONCAT(r.author_name,' → ',b.title) as label, r.rating as value, r.created_at FROM reviews r JOIN books b ON r.book_id=b.id ORDER BY r.created_at DESC LIMIT 3");
        $users   = $this->db->fetchAll("SELECT 'user' as type, username as label, id as value, created_at FROM users ORDER BY created_at DESC LIMIT 3");
        $all = array_merge($orders, $reviews, $users);
        usort($all, fn($a,$b) => strtotime($b['created_at']) - strtotime($a['created_at']));
        return array_slice($all, 0, 10);
    }
}


class ReviewModel extends BaseModel {
    protected string $table = 'reviews';

    public function getApprovedByBook(int $bookId): array {
        return $this->db->fetchAll(
            "SELECT * FROM reviews WHERE book_id = ? AND is_approved = 1 ORDER BY created_at DESC",
            [$bookId]
        );
    }

    public function getPending(): array {
        return $this->db->fetchAll(
            "SELECT r.*, b.title as book_title FROM reviews r JOIN books b ON r.book_id = b.id WHERE r.is_approved = 0 ORDER BY r.created_at DESC"
        );
    }

    public function getAllAdmin(): array {
        return $this->db->fetchAll(
            "SELECT r.*, b.title as book_title FROM reviews r JOIN books b ON r.book_id = b.id ORDER BY r.created_at DESC"
        );
    }

    public function approve(int $id): int {
        return $this->update($id, ['is_approved' => 1]);
    }

    public function getAverageRating(int $bookId): float {
        $row = $this->db->fetch(
            "SELECT AVG(rating) as avg_rating FROM reviews WHERE book_id = ? AND is_approved = 1",
            [$bookId]
        );
        return round((float)($row['avg_rating'] ?? 0), 1);
    }

    public function addReview(array $data): int {
        return $this->create([
            'book_id'     => (int)$data['book_id'],
            'user_id'     => $data['user_id'] ?? null,
            'author_name' => $data['author_name'],
            'rating'      => min(5, max(1, (int)$data['rating'])),
            'comment'     => $data['comment'],
            'is_approved' => 0,
        ]);
    }
}

class PageModel extends BaseModel {
    protected string $table = 'pages';

    public function findBySlug(string $slug): array|false {
        return $this->db->fetch("SELECT * FROM pages WHERE slug = ? AND is_active = 1", [$slug]);
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM pages WHERE is_active = 1 ORDER BY title");
    }
}


class WishlistModel extends BaseModel {
    protected string $table = 'wishlist';

    public function getUserWishlist(int $userId): array {
        return $this->db->fetchAll(
            "SELECT w.*, b.title, b.slug, b.price, b.old_price, a.name AS author_name, c.name AS category_name
             FROM wishlist w
             JOIN books b ON w.book_id = b.id
             JOIN authors a ON b.author_id = a.id
             JOIN categories c ON b.category_id = c.id
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC",
            [$userId]
        );
    }

    public function toggle(int $userId, int $bookId): array {
        $exists = $this->db->fetch(
            "SELECT id FROM wishlist WHERE user_id=? AND book_id=?", [$userId, $bookId]
        );
        if ($exists) {
            $this->db->delete('wishlist', 'user_id=? AND book_id=?', [$userId, $bookId]);
            return ['action' => 'removed', 'in_wishlist' => false];
        } else {
            $this->db->insert('wishlist', ['user_id' => $userId, 'book_id' => $bookId]);
            return ['action' => 'added', 'in_wishlist' => true];
        }
    }

    public function isInWishlist(int $userId, int $bookId): bool {
        return (bool)$this->db->fetch(
            "SELECT id FROM wishlist WHERE user_id=? AND book_id=?", [$userId, $bookId]
        );
    }

    public function getWishlistIds(int $userId): array {
        $rows = $this->db->fetchAll("SELECT book_id FROM wishlist WHERE user_id=?", [$userId]);
        return array_column($rows, 'book_id');
    }

    public function count(array $conditions = []): int {
        $userId = $conditions['user_id'] ?? 0;
        $row = $this->db->fetch("SELECT COUNT(*) as cnt FROM wishlist WHERE user_id=?", [$userId]);
        return (int)($row['cnt'] ?? 0);
    }
}
