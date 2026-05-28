const body = document.body;
const themeToggle = document.getElementById('themeToggle');
const movieSearch = document.getElementById('movieSearch');
const movieGrid = document.getElementById('movieGrid');
const resultCount = document.getElementById('resultCount');
const emptyState = document.getElementById('emptyState');

if (localStorage.getItem('theme') === 'dark') {
  body.classList.add('dark');
}

themeToggle?.addEventListener('click', () => {
  body.classList.toggle('dark');
  localStorage.setItem('theme', body.classList.contains('dark') ? 'dark' : 'light');
});

const escapeHtml = (value) =>
  String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const renderMovies = (movies) => {
  movieGrid.innerHTML = movies
    .map((movie) => {
      const meta = [movie.genre || 'Featured', movie.release_year].filter(Boolean).join(' - ');
      return `
        <article class="movie-card" data-title="${escapeHtml(movie.title.toLowerCase())}">
          <img src="${escapeHtml(movie.poster)}" alt="${escapeHtml(movie.title)} poster" loading="lazy">
          <div class="movie-info">
            <h3>${escapeHtml(movie.title)}</h3>
            <p>${escapeHtml(meta)}</p>
          </div>
        </article>
      `;
    })
    .join('');

  resultCount.textContent = `${movies.length} ${movies.length === 1 ? 'title' : 'titles'}`;
  emptyState.hidden = movies.length > 0;
};

const localSearch = (query) => {
  const cards = [...movieGrid.querySelectorAll('.movie-card')];
  let visible = 0;

  cards.forEach((card) => {
    const match = card.dataset.title.includes(query.toLowerCase());
    card.hidden = !match;
    if (match) visible += 1;
  });

  resultCount.textContent = `${visible} ${visible === 1 ? 'title' : 'titles'}`;
  emptyState.hidden = visible > 0;
};

let searchTimer;

movieSearch?.addEventListener('input', () => {
  const query = movieSearch.value.trim();
  clearTimeout(searchTimer);

  searchTimer = setTimeout(async () => {
    try {
      const response = await fetch(`search.php?q=${encodeURIComponent(query)}`);
      if (!response.ok) throw new Error('Search endpoint unavailable');
      const data = await response.json();
      renderMovies(data.movies || []);
    } catch (error) {
      localSearch(query);
    }
  }, 180);
});
