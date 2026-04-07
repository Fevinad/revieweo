document.addEventListener('DOMContentLoaded', () => {

  // ── LIKES AJAX ──
  document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      try {
        const res = await fetch('/like', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: parseInt(id) })
        });
        const data = await res.json();
        if (data.error) { showToast('Connecte-toi pour liker !', 'warn'); return; }
        btn.querySelector('.like-count').textContent = data.count;
        btn.classList.toggle('liked', data.liked);
        if (data.liked) {
          btn.style.transform = 'scale(1.2)';
          setTimeout(() => btn.style.transform = '', 200);
        }
      } catch (e) { console.error(e); }
    });
  });

  // ── TOAST NOTIFICATIONS ──
  window.showToast = function(msg, type = 'info') {
    const toast = document.createElement('div');
    toast.style.cssText = `
      position:fixed;bottom:24px;right:24px;z-index:9999;
      background:var(--bg-card);border:1px solid var(--border-green);
      color:var(--white);padding:12px 20px;border-radius:var(--radius-sm);
      font-size:14px;font-weight:500;box-shadow:var(--shadow);
      animation:fadeUp .3s ease;opacity:1;transition:opacity .3s
    `;
    toast.textContent = (type === 'warn' ? '⚠️ ' : '✅ ') + msg;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 2500);
  };

  // ── ANIMATIONS AU SCROLL ──
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.style.opacity = '1';
        e.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.critique-card').forEach((card, i) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = `opacity .4s ease ${i * 0.06}s, transform .4s ease ${i * 0.06}s, border-color .3s, box-shadow .3s`;
    observer.observe(card);
  });

});
