/**
 * Dark Shop — Admin Panel JavaScript
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {

  // Auto-dismiss flash messages
  document.querySelectorAll('.flash').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity 0.4s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 400);
    }, 4000);
  });

  // Confirm dangerous actions
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // Sidebar active state
  const path = window.location.pathname.replace(/\/$/, '');
  document.querySelectorAll('.sidebar-link').forEach(link => {
    const href = link.getAttribute('href').replace(/\/$/, '');
    if (href === path || (href !== '/admin' && path.startsWith(href))) {
      link.classList.add('active');
    }
  });

  // AJAX file upload progress
  document.querySelectorAll('form[enctype="multipart/form-data"]').forEach(form => {
    form.addEventListener('submit', function() {
      const btn = this.querySelector('button[type=submit]');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '⏳ Uploading...';
      }
    });
  });

  // Image preview in product form
  const imgInput = document.querySelector('input[name="preview_image"]');
  if (imgInput) {
    imgInput.addEventListener('change', function() {
      const file = this.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        let img = document.querySelector('.preview-img');
        if (!img) {
          img = document.createElement('img');
          img.className = 'preview-img';
          img.style.cssText = 'max-height:100px;border-radius:6px;margin-top:8px;border:1px solid var(--border)';
          this.parentNode.appendChild(img);
        }
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  // Toggle maintenance mode label
  document.querySelectorAll('input[name="maintenance_mode"]').forEach(toggle => {
    toggle.addEventListener('change', function() {
      const label = this.closest('.form-group').querySelector('label');
      if (label) label.style.color = this.checked ? 'var(--neon-pink)' : '';
    });
  });

  // Real-time slug preview from title
  const titleInput = document.querySelector('input[name="title"]');
  if (titleInput) {
    let slugPreview = document.createElement('small');
    slugPreview.style.cssText = 'color:var(--text-muted);font-size:0.75rem;display:block;margin-top:4px';
    titleInput.parentNode.appendChild(slugPreview);
    titleInput.addEventListener('input', function() {
      const slug = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/[\s]+/g, '-');
      slugPreview.textContent = 'Slug: ' + slug;
    });
    titleInput.dispatchEvent(new Event('input'));
  }

  // Coupon code auto-uppercase
  document.querySelectorAll('input[name="code"]').forEach(el => {
    el.addEventListener('input', function() { this.value = this.value.toUpperCase(); });
  });

  // Search form auto-submit on category change
  document.querySelectorAll('select[onchange]').forEach(el => {
    if (!el.getAttribute('onchange').includes('submit')) return;
  });

  // Stats counters animation
  document.querySelectorAll('.admin-stat-value').forEach(el => {
    const raw = el.textContent.trim();
    const num = parseFloat(raw.replace(/[^0-9.]/g, ''));
    if (!num || num < 10) return;
    const prefix = raw.startsWith('$') ? '$' : '';
    let current = 0;
    const step = num / 50;
    const interval = setInterval(() => {
      current = Math.min(current + step, num);
      el.textContent = prefix + (Number.isInteger(num)
        ? Math.floor(current).toLocaleString()
        : current.toFixed(2));
      if (current >= num) clearInterval(interval);
    }, 20);
  });
});
