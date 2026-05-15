(function () {
  function qs(sel, root) {
    return (root || document).querySelector(sel);
  }

  document.addEventListener('DOMContentLoaded', function () {
    var ul = document.getElementById('js-home-river');
    if (ul) {
      var base = ul.getAttribute('data-stream-url') || '';
      var offset = parseInt(ul.getAttribute('data-next-offset') || '0', 10);
      var loading = false;
      var done = false;
      var seen = new Set();

      ul.querySelectorAll('[data-post-id]').forEach(function (n) {
        seen.add(n.getAttribute('data-post-id'));
      });

      function appendRows(html) {
        if (!html) {
          return;
        }
        var tpl = document.createElement('template');
        tpl.innerHTML = html.trim();
        tpl.content.querySelectorAll('[data-post-id]').forEach(function (li) {
          var id = li.getAttribute('data-post-id');
          if (id && seen.has(id)) {
            return;
          }
          if (id) {
            seen.add(id);
          }
          ul.appendChild(li);
        });
      }

      function loadMore() {
        if (loading || done || !base) {
          return;
        }
        loading = true;
        fetch(base + '?offset=' + offset + '&lim=48', { credentials: 'same-origin' })
          .then(function (r) {
            return r.json();
          })
          .then(function (data) {
            appendRows(data.html);
            if (typeof data.next === 'number') {
              offset = data.next;
            }
            if (!data.hasMore) {
              done = true;
            }
          })
          .catch(function () {
            done = true;
          })
          .finally(function () {
            loading = false;
          });
      }

      var sentinel = document.getElementById('js-home-river-sentinel');
      if (sentinel && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(
          function (entries) {
            if (entries[0] && entries[0].isIntersecting) {
              loadMore();
            }
          },
          { rootMargin: '520px' }
        );
        io.observe(sentinel);
      }
    }

    var war = document.getElementById('js-home-comment-war');
    if (!war) {
      return;
    }
    var pollUrl = war.getAttribute('data-poll-url');
    var pollMs = parseInt(war.getAttribute('data-poll-ms') || '15000', 10);
    if (!pollUrl) {
      return;
    }

    function poll() {
      var u = pollUrl + (pollUrl.indexOf('?') >= 0 ? '&' : '?') + 's=' + Date.now();
      fetch(u, { credentials: 'same-origin' })
        .then(function (r) {
          return r.json();
        })
        .then(function (data) {
          if (data && data.html) {
            war.innerHTML = data.html;
          }
        })
        .catch(function () {});
    }

    setInterval(poll, Math.max(8000, pollMs));
  });
})();
