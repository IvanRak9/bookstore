<?php
/**
 * AuthController — реєстрація, вхід, профіль користувача
 * Патерн MVC: Controller
 */
class AuthController extends BaseController {
    private UserModel     $userModel;
    private OrderModel    $orderModel;
    private ReviewModel   $reviewModel;
    private WishlistModel $wishlistModel;

    private ?array $currentUser = null;

    public function __construct() {
        $this->userModel     = new UserModel();
        $this->orderModel    = new OrderModel();
        $this->reviewModel   = new ReviewModel();
        $this->wishlistModel = new WishlistModel();
        if (isset($_SESSION['user_id'])) {
            $this->currentUser = $this->userModel->findById($_SESSION['user_id']) ?: null;
        }
    }

    protected function render(string $view, array $data = [], bool $isAdmin = false): void {
        if ($this->currentUser !== null && !isset($data['user'])) {
            $data['user'] = $this->currentUser;
        }
        parent::render($view, $data, $isAdmin);
    }

    // ── Перевірка авторизації юзера ───────────────────────────
    private function requireUser(): void {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $this->redirect(SITE_URL . '/login');
        }
    }

    private function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }

    // ── РЕЄСТРАЦІЯ ────────────────────────────────────────────
    public function register(): void {
        if ($this->isLoggedIn()) $this->redirect(SITE_URL . '/profile');

        $errors = [];
        $old    = [];

        if ($this->isPost()) {
            $username  = $this->sanitize($this->post('username'));
            $email     = $this->sanitize($this->post('email'));
            $fullName  = $this->sanitize($this->post('full_name'));
            $password  = $this->post('password');
            $password2 = $this->post('password2');
            $old = compact('username', 'email', 'fullName');

            // Валідація
            if (mb_strlen($username) < 3)
                $errors['username'] = 'Мінімум 3 символи';
            elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username))
                $errors['username'] = 'Лише латиниця, цифри та _';
            elseif ($this->userModel->findByUsername($username))
                $errors['username'] = 'Логін вже зайнятий';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                $errors['email'] = 'Невірний формат email';
            elseif ($this->userModel->findByEmail($email))
                $errors['email'] = 'Email вже зареєстровано';

            if (mb_strlen($password) < 6)
                $errors['password'] = 'Мінімум 6 символів';
            elseif ($password !== $password2)
                $errors['password2'] = 'Паролі не збігаються';

            if (empty($errors)) {
                $id = $this->userModel->create([
                    'username'       => $username,
                    'email'          => $email,
                    'full_name'      => $fullName,
                    'password'       => password_hash($password, PASSWORD_BCRYPT),
                    'is_active'      => 1,
                    'email_verified' => 1,
                ]);
                // Очищаємо адмін-сесію щоб уникнути конфлікту прав
                unset($_SESSION['admin_id'], $_SESSION['admin_name']);

                $_SESSION['user_id']       = $id;
                $_SESSION['user_username'] = $username;
                $_SESSION['user_name']     = $fullName ?: $username;
                $this->redirect(SITE_URL . '/profile?welcome=1');
            }
        }

        $this->render('public/auth/register', compact('errors', 'old'), false);
    }

    // ── ЄДИНА ТОЧКА ВХОДУ — і для адмінів, і для юзерів ────────
    public function login(): void {
        // Якщо вже авторизований — перенаправляємо
        if (isset($_SESSION['admin_id'])) $this->redirect(SITE_URL . '/admin/dashboard');
        if ($this->isLoggedIn())          $this->redirect(SITE_URL . '/profile');

        $error = '';

        if ($this->isPost()) {
            $login    = $this->sanitize($this->post('login'));
            $password = $this->post('password');
            $remember = $this->post('remember');

            // ── КРОК 1: перевіряємо таблицю admins ───────────────
            $adminModel = new AdminModel();
            $admin = $adminModel->findByUsername($login);

            if ($admin && password_verify($password, $admin['password'])) {
                // Успішний вхід як АДМІН
                unset($_SESSION['user_id'], $_SESSION['user_username'], $_SESSION['user_name']);

                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];

                $this->redirect(SITE_URL . '/admin/dashboard');
                return;
            }

            // ── КРОК 2: перевіряємо таблицю users ────────────────
            $user = filter_var($login, FILTER_VALIDATE_EMAIL)
                ? $this->userModel->findByEmail($login)
                : $this->userModel->findByUsername($login);

            if (!$user) {
                $error = 'Користувача не знайдено';
            } elseif (!$user['is_active']) {
                $error = 'Акаунт заблоковано. Зверніться до адміністратора.';
            } elseif (!password_verify($password, $user['password'])) {
                $error = 'Невірний пароль';
            } else {
                // Успішний вхід як ЮЗЕР
                unset($_SESSION['admin_id'], $_SESSION['admin_name']);

                $_SESSION['user_id']       = $user['id'];
                $_SESSION['user_username'] = $user['username'];
                $_SESSION['user_name']     = $user['full_name'] ?: $user['username'];

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_user',
                        $user['id'] . ':' . hash('sha256', $token . SECRET_KEY),
                        time() + 86400 * 30, '/', '', false, true
                    );
                }

                $redirect = $_SESSION['redirect_after_login']
                    ?? (isset($_GET['redirect']) && str_starts_with(urldecode($_GET['redirect']), '/') && !str_starts_with(urldecode($_GET['redirect']), '//') ? SITE_URL . urldecode($_GET['redirect']) : null)
                    ?? (SITE_URL . '/profile');
                unset($_SESSION['redirect_after_login']);
                $this->redirect($redirect);
            }
        }

        $this->render('public/auth/login', compact('error'), false);
    }

    // ── ВИХІД ─────────────────────────────────────────────────
    public function logout(): void {
        unset($_SESSION['user_id'], $_SESSION['user_username'], $_SESSION['user_name']);
        unset($_SESSION['admin_id'], $_SESSION['admin_name']); // також очищаємо адмін-сесію
        setcookie('remember_user', '', time() - 3600, '/');
        $this->redirect(SITE_URL . '/');
    }

    // ── ПРОФІЛЬ ───────────────────────────────────────────────
    public function profile(): void {
        $this->requireUser();
        $userId = $_SESSION['user_id'];
        $user   = $this->userModel->findById($userId);
        if (!$user) { $this->logout(); return; }

        $welcome = $this->get('welcome') === '1';

        // Статистика
        $db = Database::getInstance();
        $orderCount   = $db->fetch("SELECT COUNT(*) as cnt FROM orders WHERE user_id=?", [$userId])['cnt'] ?? 0;
        $totalSpent   = $db->fetch("SELECT COALESCE(SUM(total_amount),0) as s FROM orders WHERE user_id=? AND status='delivered'", [$userId])['s'] ?? 0;
        $reviewCount  = $db->fetch("SELECT COUNT(*) as cnt FROM reviews WHERE user_id=?", [$userId])['cnt'] ?? 0;
        $wishCount    = $this->wishlistModel->count(['user_id' => $userId]);
        $recentOrders = $db->fetchAll("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT 5", [$userId]);
        $wishlist     = $this->wishlistModel->getUserWishlist($userId);
        $myReviews    = $db->fetchAll(
            "SELECT r.*, b.title as book_title, b.slug as book_slug FROM reviews r JOIN books b ON r.book_id=b.id WHERE r.user_id=? ORDER BY r.created_at DESC",
            [$userId]
        );

        $stats = compact('orderCount', 'totalSpent', 'reviewCount', 'wishCount');
        $this->render('public/auth/profile', compact('user', 'stats', 'recentOrders', 'wishlist', 'myReviews', 'welcome'), false);
    }

    // ── РЕДАГУВАННЯ ПРОФІЛЮ ───────────────────────────────────
    public function profileEdit(): void {
        $this->requireUser();
        $userId = $_SESSION['user_id'];
        $user   = $this->userModel->findById($userId);

        $errors  = [];
        $success = false;

        if ($this->isPost()) {
            $fullName = $this->sanitize($this->post('full_name'));
            $phone    = $this->sanitize($this->post('phone'));
            $address  = $this->sanitize($this->post('address'));
            $avatar   = $this->sanitize($this->post('avatar'));

            $newPass  = $this->post('new_password');
            $newPass2 = $this->post('new_password2');
            $oldPass  = $this->post('current_password');

            $data = ['full_name' => $fullName, 'phone' => $phone, 'address' => $address, 'avatar' => $avatar];

            // Зміна пароля
            if ($newPass !== '') {
                if (!password_verify($oldPass, $user['password']))
                    $errors['current_password'] = 'Невірний поточний пароль';
                elseif (mb_strlen($newPass) < 6)
                    $errors['new_password'] = 'Мінімум 6 символів';
                elseif ($newPass !== $newPass2)
                    $errors['new_password2'] = 'Паролі не збігаються';
                else
                    $data['password'] = password_hash($newPass, PASSWORD_BCRYPT);
            }

            if (empty($errors)) {
                $this->userModel->update($userId, $data);
                $_SESSION['user_name'] = $fullName ?: $_SESSION['user_username'];
                $user = $this->userModel->findById($userId);
                $success = true;
            }
        }

        $this->render('public/auth/profile_edit', compact('user', 'errors', 'success'), false);
    }

    // ── ВІШЛІСТ (API) ─────────────────────────────────────────
    public function wishlistToggle(): void {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false, 'message' => 'Увійдіть, щоб додати в обране', 'need_login' => true], 401);
            return;
        }
        $bookId = (int)$this->post('book_id');
        if (!$bookId) { $this->json(['success' => false, 'message' => 'Невірний запит'], 400); return; }

        $result = $this->wishlistModel->toggle($_SESSION['user_id'], $bookId);
        $this->json(['success' => true] + $result);
    }

    // ── ВІШЛІСТ (СТОРІНКА) ────────────────────────────────────
    public function wishlist(): void {
        $this->requireUser();
        $items = $this->wishlistModel->getUserWishlist($_SESSION['user_id']);
        $this->render('public/auth/wishlist', compact('items'), false);
    }
}
