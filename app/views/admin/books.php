<?php $pageTitle = 'Управління книгами'; ?>
<div class="admin-page-header">
  <h1>📖 Книги</h1>
  <button class="btn btn-primary" onclick="openModal('bookModal')">+ Додати книгу</button>
</div>
<div class="table-wrap">
  <table class="admin-table" id="booksTable">
    <thead><tr><th>ID</th><th>Назва</th><th>Автор</th><th>Категорія</th><th>Ціна</th><th>К-сть</th><th>Статус</th><th>Дії</th></tr></thead>
    <tbody>
      <?php foreach ($books as $b): ?>
      <tr id="book-row-<?= $b['id'] ?>">
        <td><?= $b['id'] ?></td>
        <td><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author_name']) ?></td>
        <td><?= htmlspecialchars($b['category_name']) ?></td>
        <td><?= number_format($b['price'], 2) ?> грн</td>
        <td><?= $b['stock_qty'] ?></td>
        <td><span class="badge badge-<?= $b['is_active'] ? 'active' : 'inactive' ?>"><?= $b['is_active'] ? 'Активна' : 'Прихована' ?></span></td>
        <td class="actions">
          <button class="btn-icon" onclick="editBook(<?= $b['id'] ?>)" title="Редагувати">✏️</button>
          <button class="btn-icon btn-danger" onclick="deleteBook(<?= $b['id'] ?>, '<?= htmlspecialchars(addslashes($b['title'])) ?>')" title="Видалити">🗑️</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Modal: Book -->
<div class="modal" id="bookModal">
  <div class="modal-overlay" onclick="closeModal('bookModal')"></div>
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="bookModalTitle">Нова книга</h3>
      <button class="modal-close" onclick="closeModal('bookModal')">✕</button>
    </div>
    <form id="bookForm" class="modal-body">
      <input type="hidden" id="bookId" name="id">
      <input type="hidden" name="action" id="bookAction" value="create">
      <div class="form-row">
        <div class="form-group">
          <label>Назва *</label>
          <input type="text" name="title" id="bookTitle" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Ціна (грн) *</label>
          <input type="number" name="price" id="bookPrice" class="form-input" step="0.01" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Автор *</label>
          <select name="author_id" id="bookAuthor" class="form-input" required>
            <?php foreach ($authors as $a): ?><option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Категорія *</label>
          <select name="category_id" id="bookCategory" class="form-input" required>
            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Стара ціна</label>
          <input type="number" name="old_price" id="bookOldPrice" class="form-input" step="0.01">
        </div>
        <div class="form-group">
          <label>Кількість</label>
          <input type="number" name="stock_qty" id="bookStock" class="form-input" value="0">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Сторінок</label>
          <input type="number" name="pages" id="bookPages" class="form-input">
        </div>
        <div class="form-group">
          <label>Рік</label>
          <input type="number" name="year_published" id="bookYear" class="form-input" min="1800" max="2030">
        </div>
      </div>
      <div class="form-group">
        <label>Видавець</label>
        <input type="text" name="publisher" id="bookPublisher" class="form-input">
      </div>
      <div class="form-group">
        <label>URL обкладинки</label>
        <input type="text" name="cover_image" id="bookCover" class="form-input" placeholder="/images/covers/book.jpg">
      </div>
      <div class="form-group">
        <label>Опис</label>
        <textarea name="description" id="bookDesc" class="form-input" rows="4"></textarea>
      </div>
      <div class="form-row">
        <label class="checkbox-label"><input type="checkbox" name="is_featured" id="bookFeatured"> Рекомендована</label>
        <label class="checkbox-label"><input type="checkbox" name="is_active" id="bookActive" checked> Активна</label>
      </div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('bookModal')">Скасувати</button>
      <button class="btn btn-primary" onclick="submitBook()">Зберегти</button>
    </div>
  </div>
</div>

<script>
const BOOKS_URL = '<?= SITE_URL ?>/admin/books';

function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }

function editBook(id) {
  const fd = new FormData();
  fd.append('action', 'get');
  fd.append('id', id);
  fetch(BOOKS_URL, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body: fd})
    .then(r => r.json()).then(data => {
      if (!data.success) return showToast(data.message, 'error');
      const b = data.data;
      document.getElementById('bookId').value = b.id;
      document.getElementById('bookAction').value = 'update';
      document.getElementById('bookTitle').value = b.title;
      document.getElementById('bookPrice').value = b.price;
      document.getElementById('bookOldPrice').value = b.old_price || '';
      document.getElementById('bookAuthor').value = b.author_id;
      document.getElementById('bookCategory').value = b.category_id;
      document.getElementById('bookStock').value = b.stock_qty;
      document.getElementById('bookPages').value = b.pages || '';
      document.getElementById('bookYear').value = b.year_published || '';
      document.getElementById('bookPublisher').value = b.publisher || '';
      document.getElementById('bookCover').value = b.cover_image || '';
      document.getElementById('bookDesc').value = b.description || '';
      document.getElementById('bookFeatured').checked = b.is_featured == 1;
      document.getElementById('bookActive').checked = b.is_active == 1;
      document.getElementById('bookModalTitle').textContent = 'Редагування книги';
      openModal('bookModal');
    })
    .catch(() => showToast('Помилка завантаження даних книги', 'error'));
}

function submitBook() {
  const form = document.getElementById('bookForm');
  const fd = new FormData(form);
  if (document.getElementById('bookFeatured').checked) fd.set('is_featured', 1);
  if (document.getElementById('bookActive').checked) fd.set('is_active', 1);
  fetch(BOOKS_URL, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body: fd})
    .then(r => r.json()).then(d => {
      if (d.success) { showToast(d.message, 'success'); closeModal('bookModal'); setTimeout(()=>location.reload(), 800); }
      else showToast(d.message, 'error');
    });
}

function deleteBook(id, title) {
  if (!confirm('Видалити книгу "' + title + '"?')) return;
  const fd = new FormData(); fd.append('action','delete'); fd.append('id', id);
  fetch(BOOKS_URL, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body: fd})
    .then(r => r.json()).then(d => {
      if (d.success) { document.getElementById('book-row-' + id)?.remove(); showToast(d.message, 'success'); }
      else showToast(d.message, 'error');
    });
}

document.getElementById('bookModalTitle') && document.querySelector('[onclick*="openModal"]')?.addEventListener('click', () => {
  document.getElementById('bookForm').reset();
  document.getElementById('bookId').value = '';
  document.getElementById('bookAction').value = 'create';
  document.getElementById('bookModalTitle').textContent = 'Нова книга';
});
</script>
