/* =====================================================
   Lollypop — JavaScript
   Mobile menu, smooth scroll, star rating, review AJAX,
   IntersectionObserver animations, toasts
   ===================================================== */

document.addEventListener('DOMContentLoaded', () => {

  /* -------------------------------------------------------
     Mobile menu toggle
     ------------------------------------------------------- */
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('icon-menu');
  const iconClose = document.getElementById('icon-close');

  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.toggle('is-open');
      iconOpen.style.display = isOpen ? 'none' : 'block';
      iconClose.style.display = isOpen ? 'block' : 'none';
    });
  }

  /* -------------------------------------------------------
     Smooth scroll for anchor links
     ------------------------------------------------------- */
  document.querySelectorAll('[data-scroll]').forEach(el => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      const target = document.querySelector(el.getAttribute('data-scroll'));
      if (target) {
        // Close mobile menu if open
        if (mobileMenu && mobileMenu.classList.contains('is-open')) {
          mobileMenu.classList.remove('is-open');
          if (iconOpen) iconOpen.style.display = 'block';
          if (iconClose) iconClose.style.display = 'none';
        }
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  /* -------------------------------------------------------
     IntersectionObserver — animate elements on scroll
     ------------------------------------------------------- */
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px',
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // Handle staggered cards
        const delay = entry.target.getAttribute('data-delay');
        if (delay) {
          entry.target.style.transitionDelay = delay + 'ms';
        }
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  document.querySelectorAll('.animate-on-scroll, .animate-card').forEach(el => {
    observer.observe(el);
  });

  /* -------------------------------------------------------
     Star rating (review form)
     ------------------------------------------------------- */
  const starContainer = document.getElementById('star-rating');
  const ratingInput = document.getElementById('rating-input');

  if (starContainer && ratingInput) {
    const stars = starContainer.querySelectorAll('.star-btn');
    
    stars.forEach(btn => {
      btn.addEventListener('click', () => {
        const value = parseInt(btn.getAttribute('data-value'));
        ratingInput.value = value;
        updateStars(value);
      });
    });

    function updateStars(rating) {
      stars.forEach(btn => {
        const v = parseInt(btn.getAttribute('data-value'));
        const svg = btn.querySelector('.star-icon');
        if (v <= rating) {
          svg.classList.remove('star-icon--empty');
          svg.classList.add('star-icon--filled');
        } else {
          svg.classList.remove('star-icon--filled');
          svg.classList.add('star-icon--empty');
        }
      });
    }
  }

  /* -------------------------------------------------------
     Review form — AJAX submit
     ------------------------------------------------------- */
  const reviewForm = document.getElementById('review-form');

  if (reviewForm) {
    reviewForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const name = document.getElementById('review-name').value.trim();
      const text = document.getElementById('review-text').value.trim();
      const rating = parseInt(document.getElementById('rating-input').value);

      if (!name || !text || !rating) {
        showToast('Заповніть усі поля та поставте оцінку.', 'error');
        return;
      }

      const submitBtn = reviewForm.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" x2="11" y1="2" y2="13"/><polygon points="22 2 15 22 11 13 2 9"/></svg>
        Надсилання...
      `;

      try {
        const response = await fetch('api/submit-review.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ author_name: name, text, rating }),
        });

        const result = await response.json();

        if (result.success) {
          showToast("Дякуємо за відгук! Він з'явиться після модерації.", 'success');
          reviewForm.reset();
          document.getElementById('rating-input').value = '0';
          // Reset stars
          document.querySelectorAll('#star-rating .star-icon').forEach(svg => {
            svg.classList.remove('star-icon--filled');
            svg.classList.add('star-icon--empty');
          });
        } else {
          showToast(result.error || 'Помилка при відправці. Спробуйте ще раз.', 'error');
        }
      } catch (err) {
        showToast('Помилка при відправці. Спробуйте ще раз.', 'error');
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" x2="11" y1="2" y2="13"/><polygon points="22 2 15 22 11 13 2 9"/></svg>
          Надіслати відгук
        `;
      }
    });
  }

  /* -------------------------------------------------------
     Toast notifications
     ------------------------------------------------------- */
  window.showToast = function(message, type = 'success') {
    // Remove existing toast
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `toast toast--${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    // Trigger animation
    requestAnimationFrame(() => {
      toast.classList.add('is-visible');
    });

    setTimeout(() => {
      toast.classList.remove('is-visible');
      setTimeout(() => toast.remove(), 300);
    }, 4000);
  };

});
