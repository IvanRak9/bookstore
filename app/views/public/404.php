<?php $pageTitle = '404 — Сторінку не знайдено'; ?>
<div class="container py-4" style="text-align:center;min-height:50vh;display:flex;flex-direction:column;align-items:center;justify-content:center">
  <div style="font-size:5rem;margin-bottom:1rem">📚</div>
  <h1 style="font-size:3rem;margin-bottom:.5rem">404</h1>
  <p style="font-size:1.2rem;color:#666;margin-bottom:2rem">На жаль, сторінку не знайдено.<br>Можливо, вона була переміщена або видалена.</p>
  <div style="display:flex;gap:1rem;flex-wrap:wrap;justify-content:center">
    <a href="<?= SITE_URL ?>/" class="btn btn-primary">🏠 На головну</a>
    <a href="<?= SITE_URL ?>/catalog" class="btn btn-outline">📖 До каталогу</a>
  </div>
</div>
