(() => {
    const container = document.querySelector('[data-facebook-posts]');
    const profileUrl = 'https://www.facebook.com/profile.php?id=100078959760472';

    if (!container) {
        return;
    }

    const dateShort = new Intl.DateTimeFormat('es-PE', {
        day: 'numeric',
        month: 'short',
    });

    const dateFull = new Intl.DateTimeFormat('es-PE', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

    container.setAttribute('aria-busy', 'true');

    fetch('api/facebook-posts.php?limit=3', {
        headers: {
            Accept: 'application/json',
        },
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error('No se pudo cargar Facebook.');
            }

            return response.json();
        })
        .then((data) => {
            if (!data.ok || !Array.isArray(data.posts) || data.posts.length === 0) {
                throw new Error('Facebook no devolvio publicaciones.');
            }

            container.innerHTML = data.posts.slice(0, 3).map(renderPost).join('');
        })
        .catch(() => {
            container.classList.add('news-grid--fallback');
        })
        .finally(() => {
            container.removeAttribute('aria-busy');
        });

    function renderPost(post) {
        const date = post.date ? new Date(post.date) : new Date((post.createdTime || 0) * 1000);
        const postUrl = post.url || profileUrl;
        const image = post.image || 'assets/hero/aniversario-calca.png';
        const title = post.title || 'Publicación reciente de Facebook';
        const excerpt = post.excerpt || post.message || '';

        return `
            <article class="news-card">
                <a class="news-card__image" href="${escapeAttribute(postUrl)}" target="_blank" rel="noopener">
                    <img src="${escapeAttribute(image)}" alt="${escapeAttribute(title)}" loading="lazy">
                    <span>${escapeHtml(formatShortDate(date))}</span>
                </a>
                <div class="news-card__body">
                    <p class="news-card__meta">${escapeHtml(formatFullDate(date))} · Facebook</p>
                    <h3><a href="${escapeAttribute(postUrl)}" target="_blank" rel="noopener">${escapeHtml(title)}</a></h3>
                    <p>${escapeHtml(excerpt)}</p>
                    <p class="news-card__stats">${escapeHtml(formatStats(post.stats))}</p>
                    <a class="read-more" href="${escapeAttribute(postUrl)}" target="_blank" rel="noopener">Ver publicación</a>
                </div>
            </article>
        `;
    }

    function formatShortDate(date) {
        return dateShort.format(date).replace('.', '');
    }

    function formatFullDate(date) {
        return dateFull.format(date);
    }

    function formatStats(stats = {}) {
        const reactions = Number(stats.reactions || 0);
        const comments = Number(stats.comments || 0);
        const shares = Number(stats.shares || 0);

        return `${reactions} reacciones · ${comments} comentarios · ${shares} compartidos`;
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function escapeAttribute(value) {
        return escapeHtml(value).replaceAll('`', '&#096;');
    }
})();
