<?php
/**
 * AdminController — контролер панелі адміністратора
 * Патерн MVC: Controller
 */
class AdminController extends BaseController {
    private AdminModel   $adminModel;
    private BookModel    $bookModel;
    private CategoryModel $categoryModel;
    private AuthorModel  $authorModel;
    private NewsModel    $newsModel;
    private GalleryModel $galleryModel;
    private UserModel    $userModel;
    private OrderModel   $orderModel;
    private ReviewModel  $reviewModel;
    private PageModel    $pageModel;

    public function __construct() {
        $this->adminModel    = new AdminModel();
        $this->bookModel     = new BookModel();
        $this->categoryModel = new CategoryModel();
        $this->authorModel   = new AuthorModel();
        $this->newsModel     = new NewsModel();
        $this->galleryModel  = new GalleryModel();
        $this->userModel     = new UserModel();
        $this->orderModel    = new OrderModel();
        $this->reviewModel   = new ReviewModel();
        $this->pageModel     = new PageModel();
    }

    // ─── AUTH ─────────────────────────────────────────────────────
    // Вхід та вихід тепер через /login і /logout (AuthController)
    // Залишаємо лише logout для кнопки в адмін-сайдбарі
    public function logout(): void {
        session_destroy();
        $this->redirect(SITE_URL . '/');
    }

    // ─── DASHBOARD ────────────────────────────────────────────────
    public function dashboard(): void {
        $this->requireAuth();
        $stats        = $this->adminModel->getDashboardStats();
        $orderStats   = $this->orderModel->getStats();
        $recentOrders = array_slice($this->orderModel->getAllAdmin(), 0, 8);
        $revenueChart = $this->adminModel->getRevenueByMonth();
        $statusChart  = $this->adminModel->getOrdersByStatus();
        $topBooks     = $this->adminModel->getTopBooks();
        $catStats     = $this->adminModel->getCategoryStats();
        $activity     = $this->adminModel->getRecentActivity();
        $this->render('admin/dashboard', compact(
            'stats','orderStats','recentOrders',
            'revenueChart','statusChart','topBooks','catStats','activity'
        ), true);
    }

    // ─── BOOKS (КАТАЛОГ) ──────────────────────────────────────────
    public function books(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $this->handleBooksAjax();
            return;
        }
        $books = $this->bookModel->getAllAdmin();
        $categories = $this->categoryModel->getAllActive();
        $authors = $this->authorModel->getAllActive();
        $this->render('admin/books', compact('books', 'categories', 'authors'), true);
    }

    private function handleBooksAjax(): void {
        $action = $this->post('action');
        try {
            switch ($action) {
                case 'create':
                    $data = $this->extractBookData();
                    $id = $this->bookModel->createWithSlug($data);
                    $book = $this->bookModel->getAllAdmin();
                    $book = array_values(array_filter($book, fn($b) => $b['id'] === $id));
                    $this->json(['success' => true, 'message' => 'Книгу додано', 'book' => $book[0] ?? []]);
                    break;
                case 'update':
                    $id = (int)$this->post('id');
                    $data = $this->extractBookData();
                    $this->bookModel->updateWithSlug($id, $data);
                    $this->json(['success' => true, 'message' => 'Книгу оновлено']);
                    break;
                case 'delete':
                    $id = (int)$this->post('id');
                    $this->bookModel->delete($id);
                    $this->json(['success' => true, 'message' => 'Книгу видалено']);
                    break;
                case 'get':
                    $id = (int)$this->post('id', $this->get('id'));
                    $book = $this->bookModel->findById($id);
                    $this->json(['success' => true, 'data' => $book]);
                    break;
                default:
                    $this->json(['success' => false, 'message' => 'Невідома дія'], 400);
            }
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function extractBookData(): array {
        return [
            'title'          => $this->sanitize($this->post('title')),
            'isbn'           => $this->post('isbn') ? $this->sanitize($this->post('isbn')) : null,
            'author_id'      => (int)$this->post('author_id'),
            'category_id'    => (int)$this->post('category_id'),
            'description'    => $this->sanitize($this->post('description')),
            'price'          => (float)$this->post('price'),
            'old_price'      => $this->post('old_price') ? (float)$this->post('old_price') : null,
            'stock_qty'      => (int)$this->post('stock_qty'),
            'pages'          => $this->post('pages') ? (int)$this->post('pages') : null,
            'year_published' => $this->post('year_published') ?: null,
            'publisher'      => $this->sanitize($this->post('publisher')),
            'language'       => $this->sanitize($this->post('language', 'Українська')),
            'cover_image'    => $this->sanitize($this->post('cover_image')) ?: null,
            'is_featured'    => $this->post('is_featured') ? 1 : 0,
            'is_active'      => $this->post('is_active') ? 1 : 0,
        ];
    }

    // ─── CATEGORIES ───────────────────────────────────────────────
    public function categories(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'create') {
                    $data = ['name' => $this->sanitize($this->post('name')), 'description' => $this->sanitize($this->post('description')), 'is_active' => 1];
                    $id = $this->categoryModel->createWithSlug($data);
                    $this->json(['success' => true, 'message' => 'Категорію додано', 'id' => $id]);
                } elseif ($action === 'update') {
                    $id = (int)$this->post('id');
                    $data = ['name' => $this->sanitize($this->post('name')), 'description' => $this->sanitize($this->post('description'))];
                    $this->categoryModel->update($id, $data);
                    $this->json(['success' => true, 'message' => 'Категорію оновлено']);
                } elseif ($action === 'delete') {
                    $id = (int)$this->post('id');
                    $booksCount = $this->bookModel->count(['category_id' => $id]);
                    if ($booksCount > 0) {
                        throw new Exception("Неможливо видалити: до категорії прив'язано {$booksCount} книг(и). Спершу перенесіть або видаліть їх.");
                    }
                    $this->categoryModel->delete($id);
                    $this->json(['success' => true, 'message' => 'Категорію видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $categories = $this->categoryModel->getAllActive();
        $this->render('admin/categories', compact('categories'), true);
    }

    // ─── AUTHORS ──────────────────────────────────────────────────
    public function authors(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'create') {
                    $data = ['name' => $this->sanitize($this->post('name')), 'bio' => $this->sanitize($this->post('bio')), 'country' => $this->sanitize($this->post('country')), 'birth_year' => $this->post('birth_year') ?: null, 'is_active' => 1];
                    $id = $this->authorModel->create($data);
                    $this->json(['success' => true, 'message' => 'Автора додано', 'id' => $id]);
                } elseif ($action === 'update') {
                    $id = (int)$this->post('id');
                    $data = ['name' => $this->sanitize($this->post('name')), 'bio' => $this->sanitize($this->post('bio')), 'country' => $this->sanitize($this->post('country')), 'birth_year' => $this->post('birth_year') ?: null];
                    $this->authorModel->update($id, $data);
                    $this->json(['success' => true, 'message' => 'Автора оновлено']);
                } elseif ($action === 'delete') {
                    $id = (int)$this->post('id');
                    $booksCount = $this->bookModel->count(['author_id' => $id]);
                    if ($booksCount > 0) {
                        throw new Exception("Неможливо видалити: автору належить {$booksCount} книг(и). Спершу перенесіть або видаліть їх.");
                    }
                    $this->authorModel->delete($id);
                    $this->json(['success' => true, 'message' => 'Автора видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $authors = $this->authorModel->getAllActive();
        $this->render('admin/authors', compact('authors'), true);
    }

    // ─── NEWS ─────────────────────────────────────────────────────
    public function news(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'create') {
                    $data = ['title' => $this->sanitize($this->post('title')), 'content' => $this->post('content'), 'excerpt' => $this->sanitize($this->post('excerpt')), 'admin_id' => $_SESSION['admin_id'], 'is_published' => $this->post('is_published') ? 1 : 0, 'published_at' => $this->post('is_published') ? date('Y-m-d H:i:s') : null];
                    $id = $this->newsModel->createWithSlug($data);
                    $this->json(['success' => true, 'message' => 'Новину додано', 'id' => $id]);
                } elseif ($action === 'update') {
                    $id = (int)$this->post('id');
                    $data = ['title' => $this->sanitize($this->post('title')), 'content' => $this->post('content'), 'excerpt' => $this->sanitize($this->post('excerpt')), 'is_published' => $this->post('is_published') ? 1 : 0];
                    if ($this->post('is_published') && !$this->db_publishedAt($id)) $data['published_at'] = date('Y-m-d H:i:s');
                    $this->newsModel->updateWithSlug($id, $data);
                    $this->json(['success' => true, 'message' => 'Новину оновлено']);
                } elseif ($action === 'delete') {
                    $this->newsModel->delete((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Новину видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $news = $this->newsModel->getAllAdmin();
        $this->render('admin/news', compact('news'), true);
    }

    private function db_publishedAt(int $id): bool {
        $n = $this->newsModel->findById($id);
        return !empty($n['published_at']);
    }

    // ─── GALLERY ──────────────────────────────────────────────────
    public function gallery(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'create') {
                    $data = ['title' => $this->sanitize($this->post('title')), 'description' => $this->sanitize($this->post('description')), 'image_path' => $this->sanitize($this->post('image_path')), 'album' => $this->sanitize($this->post('album', 'Загальне')), 'admin_id' => $_SESSION['admin_id'], 'is_active' => 1];
                    $id = $this->galleryModel->create($data);
                    $this->json(['success' => true, 'message' => 'Фото додано', 'id' => $id]);
                } elseif ($action === 'update') {
                    $id = (int)$this->post('id');
                    $data = ['title' => $this->sanitize($this->post('title')), 'description' => $this->sanitize($this->post('description')), 'album' => $this->sanitize($this->post('album'))];
                    $this->galleryModel->update($id, $data);
                    $this->json(['success' => true, 'message' => 'Фото оновлено']);
                } elseif ($action === 'delete') {
                    $this->galleryModel->delete((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Фото видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $photos = $this->galleryModel->getAllAdmin();
        $this->render('admin/gallery', compact('photos'), true);
    }

    // ─── USERS ────────────────────────────────────────────────────
    public function users(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'toggle') {
                    $id = (int)$this->post('id');
                    $user = $this->userModel->findById($id);
                    if ($user) {
                        $newStatus = $user['is_active'] ? 0 : 1;
                        $this->userModel->update($id, ['is_active' => $newStatus]);
                        $this->json(['success' => true, 'message' => $newStatus ? 'Активовано' : 'Деактивовано', 'status' => $newStatus]);
                    }
                } elseif ($action === 'set_role') {
                    $id   = (int)$this->post('id');
                    $role = $this->post('role');
                    if (!in_array($role, ['user', 'admin'])) throw new Exception('Невірна роль');
                    $this->userModel->update($id, ['role' => $role]);
                    $this->json(['success' => true, 'message' => $role === 'admin' ? '👑 Роль адміна видано' : 'Роль знято']);
                } elseif ($action === 'delete') {
                    $this->userModel->delete((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Користувача видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $users = $this->userModel->getAllAdmin();
        $this->render('admin/users', compact('users'), true);
    }

    // ─── ORDERS ───────────────────────────────────────────────────
    public function orders(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'update_status') {
                    $id = (int)$this->post('id');
                    $status = $this->post('status');
                    $allowed = ['new','processing','shipped','delivered','cancelled'];
                    if (!in_array($status, $allowed)) throw new Exception('Невірний статус');
                    $this->orderModel->updateStatus($id, $status);
                    $this->json(['success' => true, 'message' => 'Статус оновлено']);
                } elseif ($action === 'delete') {
                    $this->orderModel->delete((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Замовлення видалено']);
                } elseif ($action === 'get') {
                    $id = (int)$this->post('id', $_GET['id'] ?? 0);
                    $order = $this->orderModel->getWithItems($id);
                    $this->json(['success' => true, 'data' => $order]);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $orders = $this->orderModel->getAllAdmin();
        $stats  = $this->orderModel->getStats();
        $this->render('admin/orders', compact('orders', 'stats'), true);
    }
    // ─── REVIEWS ──────────────────────────────────────────────────
    public function reviews(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'approve') {
                    $this->reviewModel->approve((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Відгук схвалено']);
                } elseif ($action === 'delete') {
                    $this->reviewModel->delete((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Відгук видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $reviews = $this->reviewModel->getAllAdmin();
        $pending = count(array_filter($reviews, fn($r) => !$r['is_approved']));
        $this->render('admin/reviews', compact('reviews', 'pending'), true);
    }

    // ─── PAGES ────────────────────────────────────────────────────
    public function pages(): void {
        $this->requireAuth();
        if ($this->isAjax() && $this->isPost()) {
            $action = $this->post('action');
            try {
                if ($action === 'create') {
                    $slug = $this->generateSlugPublic($this->post('title'));
                    $this->pageModel->create([
                        'title'   => $this->sanitize($this->post('title')),
                        'slug'    => $slug,
                        'content' => $this->post('content'),
                        'is_active' => 1,
                    ]);
                    $this->json(['success' => true, 'message' => 'Сторінку створено']);
                } elseif ($action === 'update') {
                    $this->pageModel->update((int)$this->post('id'), [
                        'title'   => $this->sanitize($this->post('title')),
                        'content' => $this->post('content'),
                    ]);
                    $this->json(['success' => true, 'message' => 'Сторінку оновлено']);
                } elseif ($action === 'delete') {
                    $this->pageModel->delete((int)$this->post('id'));
                    $this->json(['success' => true, 'message' => 'Сторінку видалено']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return;
        }
        $pages = $this->pageModel->getAll();
        $this->render('admin/pages', compact('pages'), true);
    }

    private function generateSlugPublic(string $text): string {
        $text = mb_strtolower($text, 'UTF-8');
        $cyr = ['а','б','в','г','д','е','є','ж','з','и','і','ї','й','к','л','м','н','о','п','р','с','т','у','ф','х','ц','ч','ш','щ','ь','ю','я',' '];
        $lat = ['a','b','v','h','d','e','ye','zh','z','y','i','yi','j','k','l','m','n','o','p','r','s','t','u','f','kh','ts','ch','sh','shch','','yu','ya','-'];
        $text = str_replace($cyr, $lat, $text);
        $text = preg_replace('/[^a-z0-9\-]/', '', $text);
        return trim(preg_replace('/-+/', '-', $text), '-') ?: 'page-' . time();
    }
}
