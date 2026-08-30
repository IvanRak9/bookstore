-- ============================================================
-- Інтернет-магазин художньої літератури
-- База даних MySQL
-- ============================================================

CREATE DATABASE IF NOT EXISTS bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore;

-- Таблиця адміністраторів
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця категорій книг
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця авторів
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    bio TEXT,
    photo VARCHAR(255),
    birth_year YEAR,
    country VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця книг (Каталог продукції)
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    author_id INT NOT NULL,
    category_id INT NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    description TEXT,
    cover_image VARCHAR(255),
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    old_price DECIMAL(10,2) DEFAULT NULL,
    stock_qty INT DEFAULT 0,
    pages INT,
    year_published YEAR,
    language VARCHAR(50) DEFAULT 'Українська',
    publisher VARCHAR(150),
    rating DECIMAL(3,2) DEFAULT 0.00,
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE RESTRICT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця користувачів сайту
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    avatar VARCHAR(255),
    role ENUM('user','admin') DEFAULT 'user',
    is_active TINYINT(1) DEFAULT 1,
    email_verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця новин
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    excerpt TEXT,
    image VARCHAR(255),
    admin_id INT NOT NULL,
    is_published TINYINT(1) DEFAULT 0,
    views_count INT DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця фотогалереї
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    thumbnail_path VARCHAR(255),
    album VARCHAR(100) DEFAULT 'Загальне',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    admin_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця замовлень
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    user_id INT DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    delivery_address TEXT,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('new','processing','shipped','delivered','cancelled') DEFAULT 'new',
    payment_method ENUM('cash','card','online') DEFAULT 'cash',
    payment_status ENUM('pending','paid','refunded') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця позицій замовлення
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблиця відгуків на книги
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT DEFAULT NULL,
    author_name VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Тестові дані
-- ============================================================

-- ============================================================
-- АДМІНІСТРАТОРИ
-- Після імпорту SQL ОБОВ'ЯЗКОВО відкрийте у браузері:
--   http://bookstore.test/setup.php
-- Це встановить паролі коректно для вашого PHP-сервера.
-- Логін: admin    Пароль: admin123
-- Логін: editor   Пароль: admin123
-- ============================================================
INSERT INTO admins (username, password, email, full_name) VALUES
('admin',  'SETUP_REQUIRED', 'admin@bookstore.ua',  'Адміністратор'),
('editor', 'SETUP_REQUIRED', 'editor@bookstore.ua', 'Редактор');

INSERT INTO categories (name, slug, description, sort_order) VALUES
('Романи', 'romany', 'Класичні та сучасні романи', 1),
('Детективи', 'detektyvy', 'Детективні твори та трилери', 2),
('Фантастика', 'fantastyka', 'Наукова фантастика та фентезі', 3),
('Поезія', 'poeziya', 'Вірші та поетичні збірки', 4),
('Для дітей', 'dlya-ditey', 'Дитяча художня література', 5);

INSERT INTO authors (name, bio, birth_year, country) VALUES
('Ліна Костенко', 'Видатна українська поетеса та письменниця', 1930, 'Україна'),
('Василь Шевченко', 'Автор популярних детективних романів', 1975, 'Україна'),
('Оксана Забужко', 'Сучасна українська письменниця та есеїст', 1960, 'Україна'),
('Юрій Андрухович', 'Письменник, поет, перекладач', 1960, 'Україна'),
('Сергій Жадан', 'Поет, прозаїк, перекладач', 1974, 'Україна');

INSERT INTO books (title, slug, author_id, category_id, description, price, old_price, stock_qty, pages, year_published, is_featured) VALUES
('Маруся Чурай', 'marusya-churay', 1, 1, 'Історичний роман у віршах про трагічну долю легендарної поетеси', 250.00, 299.00, 50, 320, 1979, 1),
('Записки українського самашедшого', 'zapysky-ukrayinskoho', 1, 1, 'Сучасний роман про пошуки ідентичності', 280.00, NULL, 35, 416, 2010, 0),
('Музей покинутих секретів', 'muzey-pokynutykh-sekretiv', 3, 1, 'Монументальний роман Оксани Забужко про переплетення доль кількох поколінь', 320.00, 350.00, 28, 640, 2009, 1),
('Рекреації', 'rekreatsiyi', 4, 1, 'Перший роман Андруховича', 220.00, NULL, 42, 256, 1992, 0),
('Ворошиловград', 'voroshylovhrad', 5, 1, 'Пронизливий роман про втрачений рай', 290.00, 320.00, 61, 448, 2010, 1);

-- Тестові юзери (паролі встановлює setup.php)
INSERT INTO users (username, email, password, full_name) VALUES
('ivan_k',  'ivan@example.com',  'SETUP_REQUIRED', 'Іван Коваль'),
('olena_p', 'olena@example.com', 'SETUP_REQUIRED', 'Олена Петренко');

INSERT INTO news (title, slug, content, excerpt, admin_id, is_published, published_at) VALUES
('Нові надходження — осінь 2024', 'novi-nadzhodzennya-osin-2024', 'Раді повідомити про нові надходження художньої літератури у нашому магазині. Цієї осені ми отримали понад 200 нових найменувань від провідних українських та зарубіжних видавництв. Серед них — романи, поезія, детективи та дитяча література. Запрошуємо вас завітати та поповнити свою бібліотеку!', 'Понад 200 нових найменувань від провідних видавництв.', 1, 1, NOW()),
('Зустріч з автором: Сергій Жадан', 'zustrich-z-avtorom-zhadan', 'Запрошуємо на творчу зустріч з видатним українським письменником та поетом Сергієм Жаданом. Захід відбудеться у нашому магазині 15 листопада о 18:00. Автор презентує нову збірку віршів та роман. Вхід вільний. Кількість місць обмежена.', 'Творча зустріч у нашому магазині 15 листопада о 18:00.', 1, 1, NOW()),
('Акція: знижки до 30% на класику', 'akciya-znyzhky-na-klasyku', 'До кінця місяця діє спеціальна акція на твори класичної української літератури. Знижки від 10% до 30% на понад 150 найменувань. Скористайтеся нагодою придбати улюблені книги за вигідними цінами!', 'Знижки від 10% до 30% на твори класичної літератури.', 1, 1, NOW());

INSERT INTO gallery (title, description, image_path, album, admin_id) VALUES
('Відкриття нового залу', 'Урочисте відкриття оновленого торгівельного залу', '/images/gallery/hall-opening.jpg', 'Магазин', 1),
('Зустріч з читачами', 'Фото із заходу зустрічі з авторами', '/images/gallery/readers-meet.jpg', 'Заходи', 1),
('Книжкова виставка 2024', 'Наш стенд на виставці', '/images/gallery/exhibition.jpg', 'Виставки', 1),
('Дитячий куточок', 'Спеціальна зона для маленьких читачів', '/images/gallery/kids-corner.jpg', 'Магазин', 1);

INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, total_amount, status) VALUES
('ORD-2024-001', 'Марія Сидоренко', 'maria@mail.com', '+380501234567', 570.00, 'delivered'),
('ORD-2024-002', 'Олег Бондаренко', 'oleg@mail.com', '+380671234567', 280.00, 'processing'),
('ORD-2024-003', 'Ірина Мельник', 'iryna@mail.com', '+380931234567', 830.00, 'new');

-- ============================================================
-- ДОПОВНЕННЯ ДО СХЕМИ
-- ============================================================

-- Таблиця сторінок (Контакти, Про нас тощо)
CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pages (title, slug, content) VALUES
('Про нас', 'about',
'<h2>КнигаКрай — ваш літературний дім</h2>
<p>Ми — команда ентузіастів книги, що заснували цей магазин у 2015 році з простою метою: зробити українську та світову художню літературу доступною для кожного.</p>
<h3>Наша місія</h3>
<p>Ми віримо, що читання — це не лише відпочинок, а й розвиток. Тому ретельно підбираємо асортимент, щоб у нашому каталозі були як класичні твори, так і найсвіжіші новинки від найкращих авторів.</p>
<h3>Чому обирають нас</h3>
<ul>
<li>✅ Понад 5000 найменувань у каталозі</li>
<li>✅ Оригінальні видання від провідних видавництв</li>
<li>✅ Доставка по всій Україні</li>
<li>✅ Повернення протягом 14 днів</li>
<li>✅ Консультації від досвідчених книголюбів</li>
</ul>'),
('Контакти', 'contacts',
'<h2>Зв''яжіться з нами</h2>
<p>Ми завжди раді допомогти вам знайти потрібну книгу або відповісти на ваші запитання.</p>
<h3>📍 Адреса</h3>
<p>м. Київ, вул. Книжкова, 1, офіс 101</p>
<h3>📞 Телефон</h3>
<p>+380 44 123 45 67 (пн–пт, 9:00–18:00)</p>
<h3>✉️ Email</h3>
<p>info@knyghakray.ua</p>
<h3>🕐 Графік роботи</h3>
<p>Понеділок – П''ятниця: 9:00 – 18:00<br>Субота: 10:00 – 16:00<br>Неділя: вихідний</p>'),
('Доставка та оплата', 'delivery',
'<h2>Доставка та оплата</h2>
<h3>🚚 Способи доставки</h3>
<ul>
<li><strong>Нова Пошта</strong> — 1-3 дні, від 60 грн</li>
<li><strong>Укрпошта</strong> — 3-7 днів, від 40 грн</li>
<li><strong>Самовивіз</strong> — безкоштовно, м. Київ</li>
</ul>
<h3>💳 Способи оплати</h3>
<ul>
<li>Оплата на карту (Приват24, Monobank)</li>
<li>Накладений платіж (при отриманні)</li>
<li>Готівкою при самовивозі</li>
</ul>
<h3>↩️ Повернення</h3>
<p>Повернення та обмін товару здійснюється протягом 14 днів з дня отримання за умови збереження товарного вигляду.</p>');

-- Додаємо тестові відгуки
INSERT INTO reviews (book_id, author_name, rating, comment, is_approved) VALUES
(1, 'Олена Романенко', 5, 'Неймовірна книга! Читала на одному подиху. Ліна Костенко — геній.', 1),
(1, 'Максим Сидоренко', 4, 'Дуже сильний твір, глибокий і поетичний. Рекомендую всім.', 1),
(3, 'Ірина Коваль', 5, 'Одна з найкращих книг сучасної української літератури.', 1),
(5, 'Андрій Петренко', 5, 'Жадан вміє писати про прості речі так, що серце стискається.', 1),
(5, 'Марія Бондаренко', 4, 'Дуже атмосферно і чесно. Обов''язково до прочитання.', 1);

-- ============================================================
-- ДОПОВНЕННЯ v3: Вішліст, Сесії користувача
-- ============================================================

-- Вішліст (обрані книги)
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wish (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Прив'язуємо замовлення до user_id якщо є сесія
-- (вже є поле user_id в orders)

-- Додаємо тестового юзера (пароль: password)
-- Тестовий юзер (пароль встановлює setup.php)
INSERT IGNORE INTO users (username, email, password, full_name, phone, is_active, email_verified)
VALUES ('vasyl', 'vasyl@example.com', 'SETUP_REQUIRED', 'Василь Книголюб', '+380991234567', 1, 1);

-- ============================================================
-- ДОПОВНЕННЯ v4: Більше книг, авторів, замовлень для дашборду
-- ============================================================

-- Нові автори
INSERT INTO authors (name, bio, birth_year, country) VALUES
('Агата Крісті',    'Королева детективного жанру, найбільш видавана авторка в історії', 1890, 'Великобританія'),
('Артур Конан Дойл','Творець Шерлока Холмса', 1859, 'Великобританія'),
('Олександр Дюма',  'Французький романіст, автор пригодницьких романів', 1802, 'Франція'),
('Джоан Роулінг',   'Авторка серії про Гаррі Поттера', 1965, 'Великобританія'),
('Рей Бредбері',    'Класик американської наукової фантастики', 1920, 'США'),
('Герберт Веллс',   'Один з основоположників наукової фантастики', 1866, 'Великобританія'),
('Тарас Шевченко',  'Великий кобзар, поет, художник, мислитель', 1814, 'Україна'),
('Іван Франко',     'Видатний письменник, поет, вчений', 1856, 'Україна'),
('Всеволод Нестайко','Класик дитячої української літератури', 1930, 'Україна'),
('Стівен Кінг',     'Майстер жахів і трилерів', 1947, 'США');

-- ── Категорія 1: Романи (вже є 5, додаємо ще 4) ──────────────
INSERT INTO books (title, slug, author_id, category_id, description, price, old_price, stock_qty, pages, year_published, language, publisher, is_featured, is_active) VALUES
('Три мушкетери',       'try-mushketery',       8,  1, 'Пригодницький роман про відданість, честь і дружбу мушкетерів короля Франції', 195.00, 220.00, 45, 576, 1844, 'Українська', 'Знання', 0, 1),
('Граф Монте-Крісто',   'hraf-monte-kristo',    8,  1, 'Легендарний роман про помсту і справедливість', 340.00, NULL,   30, 1200, 1845, 'Українська', 'Фоліо',  1, 1),
('Кобзар',              'kobzar',               12, 4, 'Головна поетична збірка Тараса Шевченка', 180.00, 199.00, 100, 480, 1840, 'Українська', 'Дніпро', 1, 1),
('Захар Беркут',        'zakhar-berkut',        13, 1, 'Повість Івана Франка про захист Батьківщини', 165.00, NULL,   55,  192, 1883, 'Українська', 'Школа', 0, 1);

-- ── Категорія 2: Детективи ────────────────────────────────────
INSERT INTO books (title, slug, author_id, category_id, description, price, old_price, stock_qty, pages, year_published, language, publisher, is_featured, is_active) VALUES
('Вбивство у Східному Експресі', 'vbyvstvo-u-skhidnomu-ekspres',  6, 2, 'Класичний детектив Агати Крісті з несподіваною розв''язкою', 210.00, 250.00, 38, 256, 1934, 'Українська', 'КСД',   1, 1),
('Десять негреняток',            'desyat-negrenyatok',             6, 2, 'Найпопулярніший детективний роман усіх часів', 225.00, NULL,   27, 272, 1939, 'Українська', 'КСД',   0, 1),
('Пес Баскервілів',              'pes-baskerviliv',                7, 2, 'Найвідоміше розслідування Шерлока Холмса', 190.00, 215.00, 50, 224, 1902, 'Українська', 'Книга', 1, 1),
('Пригоди Шерлока Холмса',       'pryhody-sherloka-kholmsa',      7, 2, 'Збірка оповідань про геніального детектива', 245.00, NULL,   35, 512, 1892, 'Українська', 'Книга', 0, 1),
('Скандал у Богемії',            'skandal-u-bokhemiyi',           7, 2, 'Одне з найвідоміших оповідань про Шерлока Холмса', 160.00, 180.00, 60, 192, 1891, 'Українська', 'Клуб', 0, 1);

-- ── Категорія 3: Фантастика ───────────────────────────────────
INSERT INTO books (title, slug, author_id, category_id, description, price, old_price, stock_qty, pages, year_published, language, publisher, is_featured, is_active) VALUES
('451 градус за Фаренгейтом', '451-hradus-za-farenkheytom', 10, 3, 'Антиутопія про суспільство де книги заборонені та спалюються', 275.00, 299.00, 42, 256, 1953, 'Українська', 'Астролябія', 1, 1),
('Марсіанські хроніки',       'marsiyanski-khroniky',       10, 3, 'Поетичне і пронизливе бачення колонізації Марса',            240.00, NULL,   33, 320, 1950, 'Українська', 'Астролябія', 0, 1),
('Машина часу',               'mashyna-chasu',               11, 3, 'Класичний роман-подорож у майбутнє',                         195.00, 220.00, 55, 192, 1895, 'Українська', 'Знання',     0, 1),
('Війна світів',              'viyna-svitiv',                11, 3, 'Інопланетне вторгнення на Землю — культова наукова фантастика',210.00, NULL,  40, 224, 1898, 'Українська', 'Знання',     1, 1),
('Гаррі Поттер і філософський камінь', 'harry-potter-filosof', 9,  3, 'Перша книга легендарної серії про юного чарівника',       380.00, 420.00, 75, 352, 1997, 'Українська', 'А-БА-БА-ГА-ЛА-МА-ГА', 1, 1);

-- ── Категорія 4: Поезія ───────────────────────────────────────
INSERT INTO books (title, slug, author_id, category_id, description, price, old_price, stock_qty, pages, year_published, language, publisher, is_featured, is_active) VALUES
('Зів''яле листя',       'zivyale-lystya',       13, 4, 'Лірична збірка Івана Франка — одна з вершин українського письменства', 175.00, 199.00, 40, 208, 1896, 'Українська', 'Дніпро',  0, 1),
('Садок вишневий',       'sadok-vyshnevyi',       12, 4, 'Вибрані вірші і поеми Тараса Шевченка',                               160.00, NULL,   65, 256, 1860, 'Українська', 'Веселка', 0, 1),
('Contra spem spero',    'contra-spem-spero',     1, 4, 'Вибрані поезії Лесі Українки — великої поетеси і драматурга',         185.00, 200.00, 38, 288, 1893, 'Українська', 'Дніпро',  1, 1),
('Гайдамаки',            'haydamaky',             12, 4, 'Поема Шевченка про гайдамацьке повстання 1768 року',                  155.00, NULL,   50, 192, 1841, 'Українська', 'Школа',   0, 1);

-- ── Категорія 5: Для дітей ────────────────────────────────────
INSERT INTO books (title, slug, author_id, category_id, description, price, old_price, stock_qty, pages, year_published, language, publisher, is_featured, is_active) VALUES
('Тореадори з Васюківки',      'toreatory-z-vasyukivky',      14, 5, 'Пригоди Яви і Павлуші — найпопулярніша дитяча книга України', 195.00, 220.00, 80, 320, 1963, 'Українська', 'Веселка',  1, 1),
('Одиниця з обманом',          'odynytsia-z-obmanom',         14, 5, 'Смішна і повчальна повість Нестайка',                          175.00, NULL,   60, 256, 1969, 'Українська', 'Веселка',  0, 1),
('Незнайко в Сонячному місті', 'neznaiko-v-sonyachnomu-misti',14, 5, 'Казка про маленьких чоловічків і їхні пригоди',               210.00, 240.00, 55, 384, 1958, 'Українська', 'А-БА-БА',  0, 1),
('Гаррі Поттер і таємна кімната','harry-potter-taiemna',      9,  5, 'Друга книга серії про Гаррі Поттера',                          360.00, 400.00, 50, 384, 1998, 'Українська', 'А-БА-БА-ГА-ЛА-МА-ГА', 1, 1),
('Пригоди Пінокіо',            'pryhody-pinokio',             14, 5, 'Класична казка про дерев''яного хлопчика',                     145.00, 165.00, 70, 192, 1883, 'Українська', 'Махаон',   0, 1);

-- Більше замовлень для реалістичного дашборду
INSERT INTO orders (order_number, user_id, customer_name, customer_email, customer_phone, delivery_address, total_amount, status, payment_method, payment_status, created_at) VALUES
('ORD-2024-004', 1, 'Іван Коваль',      'ivan@example.com',   '+380501111111', 'Київ, НП №5',    540.00, 'delivered',  'card',  'paid',    DATE_SUB(NOW(), INTERVAL 30 DAY)),
('ORD-2024-005', 2, 'Олена Петренко',   'olena@example.com',  '+380672222222', 'Львів, НП №12',  315.00, 'delivered',  'cash',  'paid',    DATE_SUB(NOW(), INTERVAL 25 DAY)),
('ORD-2024-006', NULL,'Дмитро Савченко', 'dmytro@mail.com',   '+380933333333', 'Харків, НП №3',  680.00, 'delivered',  'card',  'paid',    DATE_SUB(NOW(), INTERVAL 20 DAY)),
('ORD-2024-007', 1, 'Іван Коваль',      'ivan@example.com',   '+380501111111', 'Київ, НП №5',    420.00, 'delivered',  'card',  'paid',    DATE_SUB(NOW(), INTERVAL 15 DAY)),
('ORD-2024-008', NULL,'Наталія Мороз',   'natalia@mail.com',  '+380504444444', 'Одеса, НП №7',   275.00, 'shipped',    'cash',  'pending', DATE_SUB(NOW(), INTERVAL 10 DAY)),
('ORD-2024-009', 2, 'Олена Петренко',   'olena@example.com',  '+380672222222', 'Львів, НП №12',  195.00, 'processing', 'card',  'paid',    DATE_SUB(NOW(), INTERVAL 7  DAY)),
('ORD-2024-010', NULL,'Богдан Лисенко',  'bohdan@mail.com',   '+380935555555', 'Дніпро, НП №2',  860.00, 'processing', 'card',  'paid',    DATE_SUB(NOW(), INTERVAL 5  DAY)),
('ORD-2024-011', NULL,'Вікторія Гриценко','viktoria@mail.com','+380506666666', 'Запоріжжя, НП',  340.00, 'new',        'cash',  'pending', DATE_SUB(NOW(), INTERVAL 3  DAY)),
('ORD-2024-012', 1, 'Іван Коваль',      'ivan@example.com',   '+380501111111', 'Київ, НП №5',    580.00, 'new',        'online','pending', DATE_SUB(NOW(), INTERVAL 1  DAY)),
('ORD-2024-013', NULL,'Андрій Павленко', 'andriy@mail.com',   '+380937777777', 'Полтава, НП №4', 210.00, 'new',        'cash',  'pending', NOW());

-- Позиції замовлень
INSERT INTO order_items (order_id, book_id, quantity, price) VALUES
(4, 1, 1, 250.00),(4, 3, 1, 320.00),  -- ORD-004
(5, 6, 1, 210.00),(5, 9, 1, 190.00),  -- ORD-005  (mapped to new book indices)
(6, 2, 1, 280.00),(6, 4, 1, 220.00),(6, 5, 1, 290.00), -- ORD-006
(7, 3, 1, 320.00),(7, 1, 1, 250.00),  -- ORD-007
(8, 1, 1, 275.00),                    -- ORD-008
(9, 2, 1, 195.00),                    -- ORD-009
(10,5, 2, 290.00),(10,3, 1, 320.00),  -- ORD-010
(11,4, 1, 340.00),                    -- ORD-011
(12,1, 1, 250.00),(12,5, 1, 290.00),  -- ORD-012
(13,2, 1, 210.00);                    -- ORD-013

-- Більше відгуків
INSERT INTO reviews (book_id, user_id, author_name, rating, comment, is_approved) VALUES
(6, NULL, 'Тетяна Варченко',  5, 'Незрівнянна Агата Крісті! Розгадала хто вбивця лише на останній сторінці.', 1),
(7, NULL, 'Роман Бойко',      4, 'Дуже захоплюючий детектив. Читав за один вечір!', 1),
(8, NULL, 'Ірина Луценко',    5, 'Шерлок Холмс — найкращий детектив усіх часів.', 1),
(12,NULL, 'Микола Захаренко', 5, '451 за Фаренгейтом — книга яка змушує думати. Актуальна як ніколи.', 1),
(16,NULL, 'Оля Шевченко',     5, 'Тореадори — дитинство мого дитинства! Читала своїм дітям.', 1),
(1, 1,   'Іван Коваль',      5, 'Маруся Чурай — шедевр. Перечитую кожного року.', 1),
(5, 2,   'Олена Петренко',   4, 'Ворошиловград зачепив за живе. Жадан великий.', 1),
(3, NULL, 'Степан Мартиненко',3, 'Цікаво, але не моє. Трохи важка для читання.', 0);
