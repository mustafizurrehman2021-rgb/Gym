/* ============================================
   FitZone GMS — Frontend JavaScript
   BCA Final Year Project
============================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ── Flash messages: auto-dismiss ─────────
  document.querySelectorAll('.flash').forEach(flash => {
    // Add close button
    const close = document.createElement('button');
    close.className = 'flash-close';
    close.innerHTML = '✕';
    close.onclick = () => dismissFlash(flash);
    flash.appendChild(close);

    // Auto dismiss after 4 seconds
    setTimeout(() => dismissFlash(flash), 4000);
  });

  function dismissFlash(el) {
    el.style.transition = 'opacity 0.4s, transform 0.4s';
    el.style.opacity    = '0';
    el.style.transform  = 'translateY(-8px)';
    setTimeout(() => el.remove(), 400);
  }

  // ── Confirm delete ────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure?')) {
        e.preventDefault();
      }
    });
  });

  // ── Sidebar mobile toggle ─────────────────
  const sidebar   = document.querySelector('.sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');
  const overlay   = document.getElementById('sidebarOverlay');

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      if (overlay) overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
    });
  }

  if (overlay) {
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
      overlay.style.display = 'none';
    });
  }

  // ── Tooltips ──────────────────────────────
  document.querySelectorAll('[data-tooltip]').forEach(el => {
    el.addEventListener('mouseenter', function () {
      const tip = document.createElement('div');
      tip.className = 'tooltip-popup';
      tip.textContent = this.dataset.tooltip;
      tip.style.cssText = `
        position:fixed; background:#1e2235; color:#e9eaf2;
        font-size:11px; padding:5px 10px; border-radius:6px;
        pointer-events:none; z-index:999; white-space:nowrap;
        border:1px solid rgba(255,255,255,0.1);
        box-shadow:0 4px 12px rgba(0,0,0,0.4);
      `;
      document.body.appendChild(tip);
      const rect = this.getBoundingClientRect();
      tip.style.top  = (rect.top - tip.offsetHeight - 8) + 'px';
      tip.style.left = (rect.left + rect.width / 2 - tip.offsetWidth / 2) + 'px';
      this._tip = tip;
    });
    el.addEventListener('mouseleave', function () {
      if (this._tip) { this._tip.remove(); this._tip = null; }
    });
  });

  // ── Search: live filter rows ──────────────
  const liveSearch = document.getElementById('liveSearch');
  if (liveSearch) {
    liveSearch.addEventListener('input', function () {
      const q = this.value.toLowerCase().trim();
      document.querySelectorAll('.searchable-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  // ── Auto-uppercase member ID preview ─────
  const memberIdInput = document.getElementById('memberIdInput');
  if (memberIdInput) {
    memberIdInput.addEventListener('input', function () {
      this.value = this.value.toUpperCase();
    });
  }

  // ── Payment plan auto-fill amount ────────
  const planSelect   = document.getElementById('planSelect');
  const amountInput  = document.getElementById('amountInput');
  if (planSelect && amountInput) {
    planSelect.addEventListener('change', function () {
      const opt   = this.options[this.selectedIndex];
      const price = opt.getAttribute('data-price');
      if (price) amountInput.value = price;
    });
  }

  // ── Expiry date auto-calc from plan ──────
  const planSelectMember = document.getElementById('planSelectMember');
  const joinDateInput    = document.getElementById('joinDateInput');
  const expiryDisplay    = document.getElementById('expiryDisplay');

  function calcExpiry() {
    if (!planSelectMember || !joinDateInput || !expiryDisplay) return;
    const opt      = planSelectMember.options[planSelectMember.selectedIndex];
    const duration = parseInt(opt.getAttribute('data-duration') || 0);
    const joinDate = joinDateInput.value;
    if (duration && joinDate) {
      const d = new Date(joinDate);
      d.setMonth(d.getMonth() + duration);
      expiryDisplay.textContent = '📅 Expires: ' + d.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' });
    } else {
      expiryDisplay.textContent = '';
    }
  }

  if (planSelectMember) planSelectMember.addEventListener('change', calcExpiry);
  if (joinDateInput)    joinDateInput.addEventListener('change', calcExpiry);

  // ── Password strength meter ───────────────
  const pwdInput    = document.getElementById('newPassword');
  const strengthBar = document.getElementById('strengthFill');
  const strengthMsg = document.getElementById('strengthMsg');

  if (pwdInput && strengthBar) {
    pwdInput.addEventListener('input', function () {
      const v = this.value;
      let score = 0;
      if (v.length >= 8)           score++;
      if (/[A-Z]/.test(v))         score++;
      if (/[0-9]/.test(v))         score++;
      if (/[^A-Za-z0-9]/.test(v))  score++;

      const pct   = (score / 4 * 100) + '%';
      const color = ['#f05252','#f59e0b','#38bdf8','#22c55e'][score - 1] || '#525876';
      const label = ['','Weak','Fair','Good','Strong'][score] || '';

      strengthBar.style.width      = pct;
      strengthBar.style.background = color;
      if (strengthMsg) { strengthMsg.textContent = label; strengthMsg.style.color = color; }
    });
  }

  // ── Confirm password match ────────────────
  const confirmPwd = document.getElementById('confirmPassword');
  if (pwdInput && confirmPwd) {
    function checkMatch() {
      if (confirmPwd.value && pwdInput.value !== confirmPwd.value) {
        confirmPwd.style.borderColor = '#f05252';
      } else {
        confirmPwd.style.borderColor = '';
      }
    }
    confirmPwd.addEventListener('input', checkMatch);
    pwdInput.addEventListener('input', checkMatch);
  }

  // ── Modal helpers ─────────────────────────
  window.openModal  = (id) => { const m = document.getElementById(id); if (m) m.classList.add('open'); };
  window.closeModal = (id) => { const m = document.getElementById(id); if (m) m.classList.remove('open'); };

  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function (e) {
      if (e.target === this) this.classList.remove('open');
    });
  });

  // ── Print page ────────────────────────────
  window.printPage = () => window.print();

  // ── Back to top ───────────────────────────
  const backTop = document.getElementById('backToTop');
  if (backTop) {
    window.addEventListener('scroll', () => {
      backTop.style.display = window.scrollY > 300 ? 'flex' : 'none';
    });
    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // ── Table row clickable ───────────────────
  document.querySelectorAll('tr[data-href]').forEach(row => {
    row.style.cursor = 'pointer';
    row.addEventListener('click', () => { window.location = row.dataset.href; });
  });

  // ── Stats counter animation ───────────────
  document.querySelectorAll('.stat-num[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target);
    let current  = 0;
    const step   = Math.max(1, Math.floor(target / 40));
    const timer  = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = current.toLocaleString();
      if (current >= target) clearInterval(timer);
    }, 30);
  });

  // ── Form: disable submit on double-click ──
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function () {
      const btn = this.querySelector('[type="submit"]');
      if (btn) {
        setTimeout(() => { btn.disabled = true; btn.style.opacity = '0.6'; }, 10);
        setTimeout(() => { btn.disabled = false; btn.style.opacity = ''; }, 5000);
      }
    });
  });

  // ── Smooth page load ──────────────────────
  document.body.style.opacity = '0';
  document.body.style.transition = 'opacity 0.25s';
  requestAnimationFrame(() => { document.body.style.opacity = '1'; });

});

// ── Show hamburger on mobile ──────────────────
(function () {
  const btn = document.getElementById('sidebarToggle');
  if (btn) {
    const show = () => { if (window.innerWidth <= 768) btn.style.display = 'flex'; else btn.style.display = 'none'; };
    show();
    window.addEventListener('resize', show);
  }
})();
