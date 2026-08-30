-- ============================================================
-- МІГРАЦІЯ v5: Захист від випадкового каскадного видалення
-- ------------------------------------------------------------
-- Раніше видалення категорії або автора автоматично і мовчки
-- видаляло ВСІ пов'язані книги (ON DELETE CASCADE).
-- Ця міграція змінює поведінку на RESTRICT: видалити категорію
-- чи автора можна лише якщо на них не посилається жодна книга.
--
-- Застосуйте цей файл ОДИН РАЗ на вже існуючій базі даних
-- (наприклад через phpMyAdmin / HeidiSQL / командний рядок mysql).
-- Для нових інсталяцій це вже враховано у schema.sql.
-- ============================================================

USE bookstore;

ALTER TABLE books
    DROP FOREIGN KEY books_ibfk_1,
    DROP FOREIGN KEY books_ibfk_2;

ALTER TABLE books
    ADD CONSTRAINT books_ibfk_1 FOREIGN KEY (author_id)   REFERENCES authors(id)    ON DELETE RESTRICT,
    ADD CONSTRAINT books_ibfk_2 FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT;

-- Примітка: якщо назви обмежень (constraint names) у вашій БД інші
-- (MySQL іноді нумерує їх по-своєму), спочатку перевірте актуальні
-- назви командою:
--   SHOW CREATE TABLE books;
-- і підставте правильні імена в DROP FOREIGN KEY.
