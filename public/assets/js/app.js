document.addEventListener('DOMContentLoaded', () => {
  if (window.adsbygoogle) {
    document.querySelectorAll('.adsense-placeholder ins.adsbygoogle').forEach((ins) => {
      try {
        (window.adsbygoogle = window.adsbygoogle || []).push({});
      } catch (e) {
        /* Ad blockers / consent */
      }
    });
  }

  const regRoot = document.querySelector('[data-auth-register]');
  if (!regRoot) {
    return;
  }
  const nickInput = regRoot.querySelector('[data-auth-nick-input]');
  const nickPrev = regRoot.querySelector('[data-auth-nick-preview]');
  const av = regRoot.querySelector('[data-auth-avatar]');
  if (!nickInput || !nickPrev || !av) {
    return;
  }

  const syncNick = () => {
    const raw = nickInput.value.trim();
    if (raw === '') {
      nickPrev.textContent = '닉네임 미리보기';
      av.textContent = '?';
      return;
    }
    nickPrev.textContent = raw;
    const ch = Array.from(raw)[0] || '?';
    av.textContent = ch.toUpperCase();
  };
  nickInput.addEventListener('input', syncNick);
  syncNick();

  regRoot.querySelectorAll('.auth-interest-pill').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.classList.toggle('is-on');
    });
  });
});
