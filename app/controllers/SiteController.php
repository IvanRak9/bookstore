<?php
/**
 * SiteController — контролер публічної частини сайту
 * Патерн MVC: Controller
 */
class SiteController extends BaseController {
    private BookModel     $bookModel;
    private CategoryModel $categoryModel;
    private NewsModel     $newsModel;
    private GalleryModel  $galleryModel;
    private ReviewModel   $reviewModel;
    private PageModel     $pageModel;

    private ?array $currentUser = null;

    public function __construct() {
        $this->bookModel     = new BookModel();
        $this->categoryModel = new CategoryModel();
        $this->newsModel     = new NewsModel();
        $this->galleryModel  = new GalleryModel();
        $this->reviewModel   = new ReviewModel();
        $this->pageModel     = new PageModel();
        // Завантажуємо поточного юзера для layout
        if (isset($_SESSION['user_id'])) {
            $um = new UserModel();
            $this->currentUser = $um->findById($_SESSION['user_id']) ?: null;
        }
    }

    protected function render(string $view, array $data = [], bool $isAdmin = false): void {
        // Додаємо юзера до всіх view автоматично
        if ($this->currentUser !== null && !isset($data['user'])) {
            $data['user'] = $this->currentUser;
        }
        parent::render($view, $data, $isAdmin);
    }

    public function index(): void {
        $featured   = $this->bookModel->getFeatured(6);
        $categories = $this->categoryModel->getAllActive();
        $news       = $this->newsModel->getPublished(3);
        $this->render('public/home', compact('featured', 'categories', 'news'), false);
    }

    public function catalog(): void {
        $page    = max(1, (int)$this->get('page', 1));
        $perPage = ITEMS_PER_PAGE;
        $sort    = $this->get('sort', 'newest');
        $filters = [
            'category_id' => (int)$this->get('category'),
            'search'      => $this->sanitize($this->get('search')),
            'sort'        => $sort,
        ];
        $total      = $this->bookModel->countFiltered($filters);
        $pagination = $this->paginate($total, $perPage, $page);
        $books      = $this->bookModel->getAllWithRelations($perPage, $pagination['offset'], $filters);
        $categories = $this->categoryModel->getAllActive();
        $this->render('public/catalog', compact('books', 'categories', 'filters', 'pagination', 'sort'), false);
    }

    public function book(string $slug): void {
        $book = $this->bookModel->findBySlug($slug);
        if (!$book) { http_response_code(404); $this->render('public/404', [], false); return; }
        $related   = $this->bookModel->getAllWithRelations(4, 0, ['category_id' => $book['category_id']]);
        $related   = array_filter($related, fn($b) => $b['id'] !== $book['id']);
        $reviews   = $this->reviewModel->getApprovedByBook($book['id']);
        $avgRating = $this->reviewModel->getAverageRating($book['id']);

        // Перевіряємо чи книга в обраному поточного юзера
        $inWishlist = false;
        if (isset($_SESSION['user_id'])) {
            $wm = new WishlistModel();
            $inWishlist = $wm->isInWishlist($_SESSION['user_id'], $book['id']);
        }

        // Надіслати відгук
        $reviewMsg = '';
        if ($this->isPost() && $this->post('action') === 'add_review') {
            $authorName = $this->sanitize($this->post('author_name'));
            $rating     = (int)$this->post('rating');
            $comment    = $this->sanitize($this->post('comment'));
            if ($authorName && $rating >= 1 && $rating <= 5 && $comment) {
                $this->reviewModel->addReview([
                    'book_id'     => $book['id'],
                    'author_name' => $authorName,
                    'rating'      => $rating,
                    'comment'     => $comment,
                    'user_id'     => $_SESSION['user_id'] ?? null,
                ]);
                $reviewMsg = 'success';
            } else {
                $reviewMsg = 'error';
            }
        }
        $this->render('public/book', compact('book', 'related', 'reviews', 'avgRating', 'reviewMsg', 'inWishlist'), false);
    }

    public function news(): void {
        $page    = max(1, (int)$this->get('page', 1));
        $perPage = 9;
        $total   = $this->newsModel->count(['is_published' => 1]);
        $pagination = $this->paginate($total, $perPage, $page);
        $news    = $this->newsModel->getPublished($perPage, $pagination['offset']);
        $this->render('public/news', compact('news', 'pagination'), false);
    }

    public function newsItem(string $slug): void {
        $item   = $this->newsModel->findBySlug($slug);
        if (!$item) { http_response_code(404); $this->render('public/404', [], false); return; }
        $recent = $this->newsModel->getPublished(4);
        $this->render('public/news_item', compact('item', 'recent'), false);
    }

    public function gallery(): void {
        $photos = $this->galleryModel->getAllActive();
        $albums = $this->galleryModel->getAlbums();
        $this->render('public/gallery', compact('photos', 'albums'), false);
    }

    public function page(string $slug): void {
        $page = $this->pageModel->findBySlug($slug);
        if (!$page) { http_response_code(404); $this->render('public/404', [], false); return; }
        $this->render('public/page', compact('page'), false);
    }

    // ─── КОШИК ─────────────────────────────────────────────────
    public function cart(): void {
        $this->render('public/cart', [], false);
    }

    public function checkout(): void {
        if ($this->isPost()) {
            $cartJson  = $this->post('cart_data');
            $cartItems = json_decode($cartJson, true) ?? [];
            if (empty($cartItems)) {
                $this->render('public/cart', ['checkoutError' => 'Кошик порожній'], false);
                return;
            }
            // Формуємо замовлення
            $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cartItems));
            $orderNumber = 'ORD-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
            $db = Database::getInstance();
            $orderId = $db->insert('orders', [
                'order_number'    => $orderNumber,
                'user_id'         => $_SESSION['user_id'] ?? null,
                'customer_name'   => $this->sanitize($this->post('name')),
                'customer_email'  => $this->sanitize($this->post('email')),
                'customer_phone'  => $this->sanitize($this->post('phone')),
                'delivery_address'=> $this->sanitize($this->post('address')),
                'total_amount'    => $total,
                'payment_method'  => $this->sanitize($this->post('payment', 'cash')),
                'notes'           => $this->sanitize($this->post('notes')),
                'status'          => 'new',
            ]);
            foreach ($cartItems as $item) {
                $db->insert('order_items', [
                    'order_id' => $orderId,
                    'book_id'  => (int)$item['id'],
                    'quantity' => (int)$item['qty'],
                    'price'    => (float)$item['price'],
                ]);
            }
            $this->render('public/checkout_success', compact('orderNumber', 'total'), false);
            return;
        }
        $this->render('public/checkout', [], false);
    }

    public function render404(): void {
        $this->render('public/404', [], false);
    }

    // ─── API ────────────────────────────────────────────────────
    public function apiSearch(): void {
        $query = $this->sanitize($this->get('q'));
        if (strlen($query) < 2) { $this->json(['results' => []]); return; }
        $books = $this->bookModel->getAllWithRelations(10, 0, ['search' => $query]);
        $results = array_map(fn($b) => [
            'id'     => $b['id'],
            'title'  => $b['title'],
            'author' => $b['author_name'],
            'price'  => number_format($b['price'], 2),
            'url'    => SITE_URL . '/book/' . $b['slug'],
            'slug'   => $b['slug'],
        ], $books);
        $this->json(['results' => $results, 'total' => count($results)]);
    }

    public function apiCart(): void {
        // Повертає інформацію про книги для кошика по ID
        $ids = array_map('intval', explode(',', $this->get('ids', '')));
        $ids = array_filter($ids);
        if (empty($ids)) { $this->json(['books' => []]); return; }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $books = Database::getInstance()->fetchAll(
            "SELECT id, title, price, slug FROM books WHERE id IN ($placeholders) AND is_active=1",
            $ids
        );
        $this->json(['books' => $books]);
    }
}
