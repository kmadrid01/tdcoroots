/**
 * Tdcoroots — Global UI Interactions
 */
document.addEventListener('DOMContentLoaded', function () {

  // ---- Preloader ----
  window.addEventListener('load', () => {
    const pre = document.getElementById('preloader');
    if (pre) setTimeout(() => pre.classList.add('loaded'), 300);
  });
  setTimeout(() => {
    const pre = document.getElementById('preloader');
    if (pre) pre.classList.add('loaded');
  }, 1800);

  // ---- Navbar scroll effect ----
  const navbar = document.getElementById('mainNavbar');
  function handleScroll() {
    if (!navbar) return;
    if (window.scrollY > 40) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');

    const fabTop = document.getElementById('fabTop');
    if (fabTop) {
      if (window.scrollY > 400) fabTop.classList.add('show');
      else fabTop.classList.remove('show');
    }
  }
  window.addEventListener('scroll', handleScroll);
  handleScroll();

  // ---- Back to top ----
  const fabTop = document.getElementById('fabTop');
  if (fabTop) fabTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  // ---- Scroll reveal ----
  const revealEls = document.querySelectorAll('.reveal, .reveal-scale');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(el => observer.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('in-view'));
  }

  // ---- FAQ accordion ----
  document.querySelectorAll('.faq-item').forEach(item => {
    const question = item.querySelector('.faq-question');
    if (question) {
      question.addEventListener('click', () => {
        const isOpen = item.classList.contains('open');
        item.parentElement.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
      });
    }
  });

  // ---- Hero slideshow ----
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  if (slides.length > 1) {
    let current = 0;
    setInterval(() => {
      slides[current].classList.remove('active');
      dots[current] && dots[current].classList.remove('active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('active');
      dots[current] && dots[current].classList.add('active');
    }, 4500);
    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        current = i;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
      });
    });
  }

  // ---- Shaw Tabs (Best Sellers / Latest) ----
  document.querySelectorAll('[data-tab-group]').forEach(group => {
    const groupName = group.dataset.tabGroup;
    const buttons = group.querySelectorAll('.shaw-tab-btn');
    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const target = btn.dataset.target;
        document.querySelectorAll(`[data-tab-panel][data-panel-group="${groupName}"]`).forEach(panel => {
          panel.style.display = panel.dataset.tabPanel === target ? '' : 'none';
        });
      });
    });
  });

  // ---- Cookie consent ----
  const cookieBox = document.getElementById('cookieConsent');
  if (cookieBox && !localStorage.getItem('shaw_cookie_accepted')) {
    setTimeout(() => cookieBox.style.display = 'block', 1200);
  }
  const acceptBtn = document.getElementById('acceptCookies');
  if (acceptBtn) {
    acceptBtn.addEventListener('click', () => {
      localStorage.setItem('shaw_cookie_accepted', '1');
      cookieBox.style.display = 'none';
    });
  }

  // ---- Newsletter form (AJAX) ----
  const newsletterForm = document.getElementById('newsletterForm');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const emailInput = newsletterForm.querySelector('input[type="email"]');
      const btn = newsletterForm.querySelector('button');
      const originalText = btn.innerHTML;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
      fetch(`${SITE_URL}/api/newsletter.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `email=${encodeURIComponent(emailInput.value)}`
      })
        .then(res => res.json())
        .then(data => {
          btn.innerHTML = originalText;
          showToast(data.message || 'Subscribed successfully!');
          if (data.success) newsletterForm.reset();
        })
        .catch(() => { btn.innerHTML = originalText; showToast('Something went wrong. Please try again.'); });
    });
  }

  // ---- Quick add to cart (product cards) ----
  document.body.addEventListener('click', function (e) {
    const btn = e.target.closest('.quick-add-btn');
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();
    addToCart({
      id: parseInt(btn.dataset.id),
      name: btn.dataset.name,
      slug: btn.dataset.slug,
      price: btn.dataset.price,
      image: btn.dataset.image
    }, 1);
  });

  // ---- Contact form (AJAX) ----
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const btn = contactForm.querySelector('button[type="submit"]');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Sending...';
      fetch(`${SITE_URL}/api/contact.php`, {
        method: 'POST',
        body: new FormData(contactForm)
      })
        .then(res => res.json())
        .then(data => {
          btn.disabled = false;
          btn.innerHTML = originalText;
          showToast(data.message || 'Message sent!');
          if (data.success) contactForm.reset();
        })
        .catch(() => { btn.disabled = false; btn.innerHTML = originalText; showToast('Something went wrong.'); });
    });
  }

});
