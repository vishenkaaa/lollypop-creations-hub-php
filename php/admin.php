<?php
require_once __DIR__ . '/config.php';

$error = '';
$action = $_GET['action'] ?? '';

// Handle logout
if ($action === 'logout') {
    session_destroy();
    header('Location: admin.php');
    exit;
}
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Адмін-панель — Lollypop</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php
// ─── STATE 1: Not logged in → show login form ───
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true):
?>

<div class="admin-login">
  <div class="admin-login__card">
    <h1 class="admin-login__title">🍭 Адмін-панель</h1>

    <?php if (!empty($_GET['error'])): ?>
      <div class="error-msg"><?= h($_GET['error']) ?></div>
    <?php endif; ?>

    <form method="POST" action="api/admin-login.php" class="admin-login__form">
      <input type="email" name="email" placeholder="Email" class="form-input" required />
      <input type="password" name="password" placeholder="Пароль" class="form-input" required />
      <button type="submit" class="admin-login__btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
        Увійти
      </button>
    </form>
    <a href="index.php" class="admin-login__back">← На головну</a>
  </div>
</div>

<?php
// ─── STATE 2: Admin → show review moderation ───
else:
  // Fetch all reviews from local storage
  $reviews = get_all_reviews();
  // Sort by created_at descending
  usort($reviews, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
  $pendingCount = count(array_filter($reviews, fn($r) => $r['status'] === 'pending'));

  $statusLabels = ['pending' => 'Очікує', 'approved' => 'Схвалено', 'rejected' => 'Відхилено'];
?>

<div class="admin-page">
  <header class="admin-header">
    <div class="container admin-header__inner">
      <h1 class="admin-header__title">🍭 Модерація відгуків</h1>
      <div class="admin-header__right">
        <span class="admin-header__email"><?= h($_SESSION['user_email'] ?? '') ?></span>
        <a href="admin.php?action=logout" class="admin-header__logout" title="Вийти">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
        </a>
      </div>
    </div>
  </header>

  <main class="admin-content container">
    <div class="admin-toolbar">
      <a href="index.php" class="admin-toolbar__back">← На головну</a>
      <span class="admin-toolbar__stats">
        Всього: <?= count($reviews) ?> | Очікує: <?= $pendingCount ?>
      </span>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
      <div style="background-color: hsl(160 45% 45% / 0.15); color: hsl(160 45% 35%); padding: 0.75rem 1rem; border-radius: 0.5rem; font-family: var(--font-body); font-size: 0.875rem; margin-bottom: 1rem;">
        <?= h($_GET['msg']) ?>
      </div>
    <?php endif; ?>

    <?php if (count($reviews) === 0): ?>
      <p class="admin-empty">Відгуків поки немає.</p>
    <?php else: ?>
      <div class="admin-reviews">
        <?php foreach ($reviews as $review): ?>
          <div class="admin-review">
            <div class="admin-review__body">
              <div class="admin-review__meta">
                <span class="admin-review__author"><?= h($review['author_name']) ?></span>
                <span class="admin-review__status status--<?= $review['status'] ?>">
                  <?= $statusLabels[$review['status']] ?? $review['status'] ?>
                </span>
                <div class="star-rating">
                  <?php for ($s = 1; $s <= 5; $s++): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star-icon <?= $s <= $review['rating'] ? 'star-icon--filled' : 'star-icon--empty' ?>" style="width:14px;height:14px">
                      <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                  <?php endfor; ?>
                </div>
              </div>
              <p class="admin-review__text"><?= h($review['text']) ?></p>
              <p class="admin-review__date">
                <?= date('d.m.Y', strtotime($review['created_at'])) ?>
              </p>
            </div>
            <div class="admin-review__actions">
              <?php if ($review['status'] !== 'approved'): ?>
                <form method="POST" action="api/update-review.php" style="display:inline">
                  <input type="hidden" name="id" value="<?= h($review['id']) ?>" />
                  <input type="hidden" name="status" value="approved" />
                  <button type="submit" class="admin-btn admin-btn--approve" title="Схвалити">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                  </button>
                </form>
              <?php endif; ?>
              <?php if ($review['status'] !== 'rejected'): ?>
                <form method="POST" action="api/update-review.php" style="display:inline">
                  <input type="hidden" name="id" value="<?= h($review['id']) ?>" />
                  <input type="hidden" name="status" value="rejected" />
                  <button type="submit" class="admin-btn admin-btn--reject" title="Відхилити">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                  </button>
                </form>
              <?php endif; ?>
              <form method="POST" action="api/delete-review.php" style="display:inline" onsubmit="return confirm('Видалити цей відгук?')">
                <input type="hidden" name="id" value="<?= h($review['id']) ?>" />
                <button type="submit" class="admin-btn admin-btn--delete" title="Видалити">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<?php endif; ?>

</body>
</html>
