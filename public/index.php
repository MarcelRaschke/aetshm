<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$news = array_slice(load_content('news'), 0, 3);

render_page('', 'index.php', static function () use ($news): void { ?>
    <section class="hero">
        <div class="hero-content">
            <p class="hero-kicker">Zürich · Progressive House</p>
            <h1><?= h(SITE_NAME) ?></h1>
            <p class="tagline" lang="en"><?= h(SITE_TAGLINE) ?></p>
            <p class="hero-radio"><strong>Radio LoRa</strong> · Donnerstag 00:00–06:00<br>
                Blue Dimension und Galaxy Space Night.</p>
            <a class="hero-link" href="music.php">Zum Musikarchiv <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section aria-labelledby="latest-news">
        <div class="section-header">
            <h2 id="latest-news">Neueste News</h2>
            <a href="news.php">Alle News <span aria-hidden="true">→</span></a>
        </div>
        <div class="news-grid">
            <?php foreach ($news as $item): ?>
                <article class="card">
                    <p><?= sanitize_html($item['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php });
