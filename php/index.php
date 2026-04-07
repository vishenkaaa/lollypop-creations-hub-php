<?php
require_once __DIR__ . '/config.php';

// Fetch approved reviews from local storage
$reviews = get_approved_reviews();
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lollypop — Крафтова майстерня карамелі</title>
  <meta name="description" content="Крафтова майстерня карамелі Lollypop. Унікальні карамельки з малюнком всередині для брендів, подарунків та свят. Ручна робота, натуральні інгредієнти." />
  <meta name="author" content="Lollypop" />

  <meta property="og:title" content="Lollypop — Крафтова майстерня карамелі" />
  <meta property="og:description" content="Унікальні карамельки з малюнком всередині. Ручна робота для вашого бренду." />
  <meta property="og:type" content="website" />

  <meta name="twitter:card" content="summary_large_image" />

  <link rel="icon" href="favicon.svg" type="image/svg+xml" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<!-- ============================================================
     HEADER
     ============================================================ -->
<header class="header">
  <div class="container header__inner">
    <a href="#hero" data-scroll="#hero" class="header__logo">🍭 Lollypop</a>

    <!-- Desktop nav -->
    <nav class="header__nav">
      <a href="#hero" data-scroll="#hero" class="header__nav-link">Головна</a>
      <a href="#products" data-scroll="#products" class="header__nav-link">Продукція</a>
      <a href="#custom" data-scroll="#custom" class="header__nav-link">Кастомні</a>
      <a href="#about" data-scroll="#about" class="header__nav-link">Про нас</a>
      <a href="#reviews" data-scroll="#reviews" class="header__nav-link">Відгуки</a>
      <a href="#contacts" data-scroll="#contacts" class="header__nav-link">Контакти</a>
    </nav>

    <!-- Mobile toggle -->
    <button class="header__toggle" id="menu-toggle" aria-label="Мобільне меню">
      <svg id="icon-menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
      <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
    </button>
  </div>

  <!-- Mobile menu -->
  <div class="header__mobile-menu" id="mobile-menu">
    <div class="header__mobile-nav">
      <a href="#hero" data-scroll="#hero" class="header__mobile-link">Головна</a>
      <a href="#products" data-scroll="#products" class="header__mobile-link">Продукція</a>
      <a href="#custom" data-scroll="#custom" class="header__mobile-link">Кастомні</a>
      <a href="#about" data-scroll="#about" class="header__mobile-link">Про нас</a>
      <a href="#reviews" data-scroll="#reviews" class="header__mobile-link">Відгуки</a>
      <a href="#contacts" data-scroll="#contacts" class="header__mobile-link">Контакти</a>
    </div>
  </div>
</header>

<main>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section id="hero" class="hero bg-gradient-hero">
  <!-- Background image -->
  <div class="hero__bg">
    <img src="assets/hero-candy.jpg" alt="Крафтові карамельки Lollypop" width="1920" height="1080" />
    <div class="hero__bg-overlay"></div>
  </div>

  <div class="container hero__content">
    <div class="hero__content-inner">
      <span class="hero__badge">Крафтова майстерня карамелі</span>
      <h1 class="hero__title">
        Солодощі з <span class="text-gradient-candy">душею</span><br>та малюнком
      </h1>
      <p class="hero__subtitle">
        Виготовляємо унікальні круглі карамельки з будь-яким малюнком всередині — ідеально для вашого бренду, подарунків та тематичних свят.
      </p>
      <div class="hero__buttons">
        <a href="#custom" data-scroll="#custom" class="btn-primary">Замовити кастомні</a>
        <a href="#products" data-scroll="#products" class="btn-outline">Переглянути продукцію</a>
      </div>
    </div>
  </div>

  <!-- Floating decorative emoji -->
  <div class="hero__deco hero__deco--1">🍬</div>
  <div class="hero__deco hero__deco--2">🍭</div>
</section>


<!-- ============================================================
     PRODUCTS SECTION
     ============================================================ -->
<section id="products" class="products bg-gradient-section">
  <div class="container">
    <div class="section-header animate-on-scroll">
      <span class="section-badge section-badge--accent">Наш асортимент</span>
      <h2 class="section-title">Стандартна продукція</h2>
      <p class="section-subtitle">
        Кожна цукерка — маленький шедевр ручної роботи, створений з любов'ю та найкращих інгредієнтів.
      </p>
    </div>

    <div class="products__grid">
      <?php
      $products = [
        ['title' => 'Фруктові льодяники', 'desc' => 'Яскраві карамельки з натуральними фруктовими смаками — полуниця, манго, яблуко, цитрус.', 'img' => 'products-fruit.jpg'],
        ['title' => 'Класична карамель', 'desc' => 'Ніжна вершкова карамель з горіхами та морською сіллю за традиційними рецептами.', 'img' => 'products-caramel.jpg'],
        ['title' => "М'ятні цукерки", 'desc' => "Освіжаючі м'ятні та трав'яні льодяники в крафтовій упаковці.", 'img' => 'products-mint.jpg'],
        ['title' => 'Подарункові набори', 'desc' => 'Гарно упаковані набори асорті — ідеальний подарунок для будь-якого свята.', 'img' => 'products-gift.jpg'],
      ];
      foreach ($products as $i => $product): ?>
        <div class="product-card animate-card" data-delay="<?= $i * 150 ?>">
          <div class="product-card__image">
            <img src="assets/<?= $product['img'] ?>" alt="<?= h($product['title']) ?>" loading="lazy" width="800" height="800" />
          </div>
          <div class="product-card__body">
            <h3 class="product-card__title"><?= h($product['title']) ?></h3>
            <p class="product-card__desc"><?= h($product['desc']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ============================================================
     CUSTOM SECTION
     ============================================================ -->
<section id="custom" class="custom">
  <div class="container">
    <div class="custom__grid">
      <!-- Image -->
      <div class="custom__image-wrap animate-on-scroll from-left">
        <div class="custom__image">
          <img src="assets/custom-candy.jpg" alt="Кастомна карамелька з логотипом" loading="lazy" width="1024" height="1024" />
        </div>
        <div class="custom__stat">
          <p class="custom__stat-num">100%</p>
          <p class="custom__stat-label">ручна робота</p>
        </div>
      </div>

      <!-- Content -->
      <div class="animate-on-scroll from-right">
        <span class="section-badge section-badge--secondary">Унікальна пропозиція</span>
        <h2 class="custom__title">
          Карамельки з <span class="text-gradient-candy">вашим малюнком</span>
        </h2>
        <p class="custom__desc">
          Ми створюємо унікальні круглі карамельки, де ваш логотип чи будь-який малюнок проходить наскрізь через усю цукерку. 
          Зріжте її в будь-якому місці — і побачите ваш дизайн!
        </p>

        <div class="features-grid">
          <div class="feature">
            <div class="feature__icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <div>
              <h3 class="feature__title">Ваш дизайн</h3>
              <p class="feature__text">Будь-який малюнок, логотип чи напис всередині карамельки.</p>
            </div>
          </div>
          <div class="feature">
            <div class="feature__icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
            </div>
            <div>
              <h3 class="feature__title">Для бізнесу</h3>
              <p class="feature__text">Брендовані солодощі для промо-акцій, подій та корпоративних подарунків.</p>
            </div>
          </div>
          <div class="feature">
            <div class="feature__icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v10H4V12"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
            </div>
            <div>
              <h3 class="feature__title">Тематичні набори</h3>
              <p class="feature__text">Весілля, дні народження, свята — створимо набір під вашу тему.</p>
            </div>
          </div>
          <div class="feature">
            <div class="feature__icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/></svg>
            </div>
            <div>
              <h3 class="feature__title">Ручна робота</h3>
              <p class="feature__text">Кожна карамелька виготовляється вручну нашими майстрами.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     ABOUT SECTION
     ============================================================ -->
<section id="about" class="about bg-gradient-section">
  <div class="container">
    <div class="about__grid">
      <!-- Text -->
      <div class="animate-on-scroll">
        <span class="section-badge section-badge--mint">Про майстерню</span>
        <h2 class="about__title">
          Lollypop — де народжується <span class="text-gradient-candy">магія смаку</span>
        </h2>
        <div class="about__text">
          <p>
            Наша крафтова майстерня — це місце, де традиційні рецепти зустрічаються з сучасним дизайном. 
            Кожна карамелька створюється вручну з ретельно відібраних інгредієнтів.
          </p>
          <p>
            Ми спеціалізуємося на унікальній технології створення карамельок з малюнком всередині. 
            Це кропітка ручна робота, яка вимагає майстерності та уваги до деталей.
          </p>
          <p>
            Від простих фруктових льодяників до складних корпоративних замовлень — ми підходимо до кожного проєкту з однаковою пристрастю та професіоналізмом.
          </p>
        </div>

        <div class="about__stats">
          <div>
            <p class="about__stat-num">5+</p>
            <p class="about__stat-label">років досвіду</p>
          </div>
          <div>
            <p class="about__stat-num">1000+</p>
            <p class="about__stat-label">задоволених клієнтів</p>
          </div>
          <div>
            <p class="about__stat-num">50+</p>
            <p class="about__stat-label">видів продукції</p>
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="animate-on-scroll" style="transition-delay: 200ms">
        <div class="about__image">
          <img src="assets/workshop.jpg" alt="Майстерня Lollypop" loading="lazy" width="1200" height="800" />
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     REVIEWS SECTION
     ============================================================ -->
<section id="reviews" class="reviews bg-gradient-section">
  <div class="container">
    <div class="section-header animate-on-scroll">
      <span class="section-badge section-badge--pink">Відгуки</span>
      <h2 class="section-title">Що кажуть наші клієнти</h2>
    </div>

    <?php if (count($reviews) > 0): ?>
      <div class="reviews__grid">
        <?php foreach ($reviews as $i => $review): ?>
          <div class="review-card animate-card" data-delay="<?= $i * 100 ?>">
            <div class="star-rating">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star-icon <?= $s <= $review['rating'] ? 'star-icon--filled' : 'star-icon--empty' ?>">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
              <?php endfor; ?>
            </div>
            <p class="review-card__text"><?= h($review['text']) ?></p>
            <p class="review-card__author">— <?= h($review['author_name']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="reviews__empty">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
        <p>Поки що відгуків немає. Будьте першим!</p>
      </div>
    <?php endif; ?>

    <!-- Submit form -->
    <div class="review-form-wrap animate-on-scroll">
      <div class="review-form">
        <h3 class="review-form__title">Залишити відгук</h3>
        <form id="review-form">
          <div class="form-group">
            <label for="review-name">Ваше ім'я</label>
            <input type="text" id="review-name" name="author_name" placeholder="Тарас" class="form-input" />
          </div>
          <div class="form-group">
            <label>Оцінка</label>
            <div class="star-rating star-rating--interactive" id="star-rating">
              <input type="hidden" id="rating-input" name="rating" value="0" />
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <button type="button" class="star-btn" data-value="<?= $s ?>">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star-icon star-icon--lg star-icon--empty">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                  </svg>
                </button>
              <?php endfor; ?>
            </div>
          </div>
          <div class="form-group">
            <label for="review-text">Ваш відгук</label>
            <textarea id="review-text" name="text" rows="4" placeholder="Розкажіть про ваш досвід..." class="form-input"></textarea>
          </div>
          <button type="submit" class="btn-submit">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" x2="11" y1="2" y2="13"/><polygon points="22 2 15 22 11 13 2 9"/></svg>
            Надіслати відгук
          </button>
        </form>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     CONTACTS SECTION
     ============================================================ -->
<section id="contacts" class="contacts">
  <div class="container">
    <div class="section-header animate-on-scroll">
      <span class="section-badge section-badge--primary">Зв'яжіться з нами</span>
      <h2 class="section-title">Контакти</h2>
      <p class="section-subtitle">
        Зателефонуйте або напишіть нам — обговоримо ваше замовлення та підберемо ідеальне рішення.
      </p>
    </div>

    <div class="contacts__grid">
      <!-- Workshop info -->
      <div class="contact-card animate-on-scroll">
        <h3 class="contact-card__title">Майстерня</h3>
        <div class="contact-info">
          <div class="contact-info__item">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <div>
              <p class="contact-info__label">Адреса</p>
              <p class="contact-info__value">м. Київ, вул. Солодка, 12</p>
            </div>
          </div>
          <div class="contact-info__item">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <div>
              <p class="contact-info__label">Графік роботи</p>
              <p class="contact-info__value">Пн–Пт: 9:00–18:00</p>
              <p class="contact-info__value">Сб: 10:00–15:00</p>
            </div>
          </div>
          <div class="contact-info__item">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
            <div>
              <p class="contact-info__label">Видача замовлень</p>
              <p class="contact-info__value">Особисто у майстерні за попереднім узгодженням</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Manager 1 -->
      <div class="manager-card animate-on-scroll" style="transition-delay: 150ms">
        <div class="manager-card__avatar"><span>О</span></div>
        <h3 class="manager-card__name">Олена Петренко</h3>
        <p class="manager-card__role">Менеджер з продажу</p>
        <div class="manager-card__links">
          <a href="tel:+380671234567" class="manager-card__link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>+380 67 123 45 67</span>
          </a>
          <a href="mailto:olena@lollypop.ua" class="manager-card__link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <span>olena@lollypop.ua</span>
          </a>
        </div>
      </div>

      <!-- Manager 2 -->
      <div class="manager-card animate-on-scroll" style="transition-delay: 300ms">
        <div class="manager-card__avatar"><span>А</span></div>
        <h3 class="manager-card__name">Андрій Коваленко</h3>
        <p class="manager-card__role">Корпоративні замовлення</p>
        <div class="manager-card__links">
          <a href="tel:+380509876543" class="manager-card__link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>+380 50 987 65 43</span>
          </a>
          <a href="mailto:andrii@lollypop.ua" class="manager-card__link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <span>andrii@lollypop.ua</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

</main>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="footer">
  <div class="container footer__inner">
    <p class="footer__logo">🍭 Lollypop</p>
    <p class="footer__copy">© <?= date('Y') ?> Крафтова майстерня карамелі. Усі права захищені.</p>
  </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
