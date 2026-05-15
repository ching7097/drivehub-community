(() => {
  const root = document.querySelector('[data-post-live]');
  if (!root) return;

  const postId = root.getAttribute('data-post-id');
  if (!postId) return;

  const url = `${root.getAttribute('data-live-url') || ''}?id=${encodeURIComponent(postId)}`;
  const ccEl = root.querySelector('[data-live-cc]');
  const hEl = root.querySelector('[data-live-1h]');
  const pulse = root.querySelector('[data-live-pulse]');

  let lastCc = parseInt(root.getAttribute('data-initial-cc') || '0', 10) || 0;

      const bump = () => {
    if (!pulse) return;
    pulse.classList.remove('is-bump');
    void pulse.offsetWidth;
    pulse.classList.add('is-bump');
  };

  const tick = async () => {
    try {
      const res = await fetch(url, { credentials: 'same-origin', cache: 'no-store' });
      const j = await res.json();
      if (!j || !j.ok) return;
      const cc = parseInt(String(j.comment_count), 10) || 0;
      const h = parseInt(String(j.recent_1h), 10) || 0;
      if (ccEl) ccEl.textContent = String(cc);
      if (hEl) hEl.textContent = String(h);
      if (cc > lastCc) {
        bump();
        lastCc = cc;
      }
    } catch {
      /* offline / adblock */
    }
  };

  setInterval(tick, 11000 + Math.floor(Math.random() * 4000));
  setTimeout(tick, 1800);
})();
