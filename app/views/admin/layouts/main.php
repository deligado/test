<?php
/**
 * Minimal admin layout scaffold for Detera-style grouped navigation.
 * Integrate with the existing renderer by passing $title and $content.
 */
$title = $title ?? 'Admin Panel';
$content = $content ?? '';
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="/public/assets/css/admin.css">
</head>
<body class="admin">
<div class="admin-shell">
  <aside class="admin-sidebar" data-admin-sidebar>
    <h4>Detera Admin</h4>

    <?php $groups = [
      'Site Ayarları' => ['Genel ayarlar', 'SMTP Ayarları', 'Kullanıcılar', 'Export'],
      'Site Sayfaları' => ['Sayfalar', 'Hakkımızda', 'Referanslar', 'Hizmetler'],
      'İçerikler' => ['Menüler', 'Bölümler', 'Makaleler', 'Makale Kategorileri', 'Makale Alt kategorileri', 'Bilgi Bankası'],
      'Topluluk' => ['Topluluk Yazıları', 'Topluluk Yazı Kategorileri', 'Topluluk Rankları'],
      'Diğer' => ['Müşteriler', 'Audit logları'],
      'Tasarım' => ['Homepage Builder', 'Renk değiştirici', 'Anasayfa Arkaplanı', 'banner', 'slider', 'medya', 'Footer menü Özelleştirmeleri'],
    ]; ?>

    <?php foreach ($groups as $groupLabel => $items): ?>
      <div data-admin-group>
        <button type="button" class="admin-group-toggle" data-admin-group-toggle>
          <?= htmlspecialchars($groupLabel, ENT_QUOTES, 'UTF-8') ?>
        </button>
        <div class="admin-group-links" data-admin-group-panel>
          <ul>
            <?php foreach ($items as $item): ?>
              <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endforeach; ?>
  </aside>

  <main class="admin-main">
    <button type="button" data-admin-sidebar-toggle>☰</button>
    <div class="admin-card">
      <?= $content ?>
    </div>
  </main>
</div>
<script src="/public/assets/admin.js"></script>
</body>
</html>
