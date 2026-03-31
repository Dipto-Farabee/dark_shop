/**
 * Dark Shop — Main Frontend JavaScript
 */
'use strict';

// ── Cart Management ──────────────────────────────────────────
const Cart = {
  add(productId) {
    fetch(`${APP_URL}/cart/add`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
      body: JSON.stringify({ product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        Cart.updateBadge(data.count);
        Toast.show('Added to cart!', 'success');
      }
    })
    .catch(() => Toast.show('Error adding to cart', 'error'));
  },

  remove(productId) {
    fetch(`${APP_URL}/cart/remove`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
      body: JSON.stringify({ product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
      Cart.updateBadge(data.count);
      Toast.show('Removed from cart', 'info');
      const row = document.getElementById('cart-item-' + productId);
      if (row) row.remove();
    });
  },

  updateBadge(count) {
    const badge = document.querySelector('.cart-badge');
    if (badge) {
      badge.textContent = count;
      badge.style.display = count > 0 ? 'flex' : 'none';
    }
  }
};

// ── Toast Notifications ──────────────────────────────────────
const Toast = {
  show(message, type = 'info', duration = 3500) {
    const colors = { success:'#00ff88', error:'#ff2d78', warning:'#ffe900', info:'#00d4ff' };
    const icons  = { success:'✓', error:'✕', warning:'⚠', info:'ℹ' };
    const toast = document.createElement('div');
    toast.style.cssText = `
      position:fixed; bottom:24px; right:24px; z-index:9999;
      background:#0f0f18; border:1px solid ${colors[type]}50;
      color:${colors[type]}; padding:14px 20px; border-radius:8px;
      font-family:'Rajdhani',sans-serif; font-size:0.95rem; font-weight:600;
      display:flex; align-items:center; gap:10px;
      box-shadow:0 8px 32px #00000060;
      animation:toastIn 0.3s ease;
      max-width:340px;
    `;
    toast.innerHTML = `<span style="font-size:1.2rem">${icons[type]}</span>${message}`;
    document.body.appendChild(toast);
    setTimeout(() => {
      toast.style.animation = 'toastOut 0.3s ease forwards';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  }
};

// ── Smooth page load animations ──────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  // Animate cards on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.product-card, .card, .stat-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
  });

  // Add to cart forms via AJAX
  document.querySelectorAll('#addToCartForm').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      const productId = form.querySelector('[name=product_id]').value;
      Cart.add(productId);
    });
  });

  // Auto-dismiss flash messages
  document.querySelectorAll('.flash').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-10px)';
      setTimeout(() => el.remove(), 500);
    }, 5000);
  });

  // Confirm dangerous actions
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // Image preview on file select
  document.querySelectorAll('input[type=file][accept*=image]').forEach(input => {
    input.addEventListener('change', function() {
      const file = this.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        let preview = this.previousElementSibling;
        if (!preview || preview.tagName !== 'IMG') {
          preview = document.createElement('img');
          preview.style.cssText = 'max-height:80px;border-radius:4px;margin-bottom:8px;display:block';
          this.parentNode.insertBefore(preview, this);
        }
        preview.src = e.target.result;
      };
      reader.readAsDataURL(file);
    });
  });

  // Number counter animation
  document.querySelectorAll('.stat-value, .hero-stat .num').forEach(el => {
    const end = parseFloat(el.textContent.replace(/[^0-9.]/g, ''));
    if (!end) return;
    let start = 0;
    const step = end / 40;
    const prefix = el.textContent.replace(/[0-9.,]+/, '').trim().replace(/\d.*$/, '');
    const timer = setInterval(() => {
      start = Math.min(start + step, end);
      el.textContent = el.textContent.replace(/[\d,]+/, Math.floor(start).toLocaleString());
      if (start >= end) clearInterval(timer);
    }, 25);
  });
});

// ── CSS keyframes for toast ──────────────────────────────────
const style = document.createElement('style');
style.textContent = `
  @keyframes toastIn  { from { transform:translateX(40px); opacity:0; } to { transform:translateX(0); opacity:1; } }
  @keyframes toastOut { from { opacity:1; } to { opacity:0; transform:translateX(40px); } }
`;
document.head.appendChild(style);
