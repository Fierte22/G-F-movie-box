<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$user = current_user();
$flash = flash_message();
$movies = [];
$dbError = null;

try {
    $movies = db()->query('SELECT id, title, poster, genre, release_year FROM movies ORDER BY id')->fetchAll();
} catch (Throwable $error) {
    $dbError = 'Database is not connected yet. Import database.sql in phpMyAdmin and start MySQL in XAMPP.';
    foreach (array_merge(range(3, 55), [61, 62, 64]) as $imageNumber) {
        $movies[] = [
            'id' => $imageNumber,
            'title' => 'Movie ' . $imageNumber,
            'poster' => $imageNumber . '.jpg',
            'genre' => 'Featured',
            'release_year' => null,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G&F Box</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php" aria-label="G&F Box home">
            <img src="logo2.webp" alt="G&F Box logo">
            <span>G&F Box</span>
        </a>

        <form class="search" role="search" autocomplete="off">
            <input id="movieSearch" type="search" placeholder="Search movies by name..." aria-label="Search movies">
        </form>

        <nav class="nav-actions" aria-label="Main navigation">
            <?php if ($user): ?>
                <span class="welcome">Hi, <?= htmlspecialchars($user['username']) ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a class="primary-link" href="register.php">Create account</a>
            <?php endif; ?>
            <button class="theme-button" id="themeToggle" type="button" aria-label="Toggle dark mode">Theme</button>
        </nav>
    </header>

    <main class="shell">
        <?php if ($flash): ?>
            <p class="alert success"><?= htmlspecialchars($flash) ?></p>
        <?php endif; ?>

        <?php if ($dbError): ?>
            <p class="alert warning"><?= htmlspecialchars($dbError) ?></p>
        <?php endif; ?>

        <section class="hero">
            <div>
                <p class="eyebrow">Movie library</p>
                <h1>Find your next watch fast.</h1>
            </div>
            <p class="hero-copy">Search updates instantly and loads from MySQL when XAMPP is running.</p>
        </section>

        <section>
            <div class="section-head">
                <h2>Movies</h2>
                <span id="resultCount"><?= count($movies) ?> titles</span>
            </div>
            <div class="movie-grid" id="movieGrid">
                <?php foreach ($movies as $movie): ?>
                    <article class="movie-card" data-title="<?= htmlspecialchars(strtolower($movie['title'])) ?>">
                        <img src="<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?> poster" loading="lazy">
                        <div class="movie-info">
                            <h3><?= htmlspecialchars($movie['title']) ?></h3>
                            <p>
                                <?= htmlspecialchars($movie['genre'] ?? 'Featured') ?>
                                <?php if (!empty($movie['release_year'])): ?>
                                    - <?= htmlspecialchars((string) $movie['release_year']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="empty-state" id="emptyState" hidden>No movies found.</p>
        </section>
    </main>

    <script src="app.js"></script>
</body>
</html>
