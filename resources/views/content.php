<?php

use Classes\Base;

/** @var Base $base */

$dataSources = [
    'restapi' => 'REST API',
    'database' => 'Database',
    'defaultData' => 'Default',
];

$requestedSource = $_GET['dataSource'] ?? '';
$activeSource = is_string($requestedSource) && isset($dataSources[$requestedSource]) ? $requestedSource : '';

?>
<div class="container-xl py-4">
    <header class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="brand"><a href="<?= htmlspecialchars($base->getHome() ?: './') ?>">Data Paginator</a></h1>
            <p class="tagline">One paginator, three data sources. Hand-written PHP.</p>
        </div>
        <a class="repo-link" href="https://github.com/dombodev/paginator">View source</a>
    </header>

    <main>
        <div class="toolbar">
            <nav class="sources" aria-label="Data source">
                <?php foreach ($dataSources as $source => $label) : ?>
                    <a href="?dataSource=<?= $source ?>"
                        <?= $source === $activeSource ? 'class="active" aria-current="true"' : '' ?>
                    ><?= $label ?></a>
                <?php endforeach; ?>
            </nav>
            <p class="result-count" id="result-count" role="status"></p>
        </div>

        <?php if ($activeSource === '') : ?>
            <div class="message">
                <h2>Pick a data source</h2>
                <p>The same PHP class paginates all three. Choose one above to see it work.</p>
            </div>
        <?php else : ?>
            <noscript>
                <div class="message"><p>This demo loads its records with JavaScript. Enable it to continue.</p></div>
            </noscript>

            <div class="message message-error" id="error-message" role="alert" hidden>
                <h2>Couldn't load this page</h2>
                <p id="error-text"></p>
                <a class="btn-retry" id="error-action" href=""></a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3" id="cards" aria-busy="true">
                <?php for ($i = 0; $i < 12; $i++) : ?>
                    <div class="col">
                        <div class="person-card skeleton" aria-hidden="true">
                            <div class="tile"></div>
                            <div class="details"><span></span><span></span><span></span></div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <template id="card-template">
                <div class="col">
                    <article class="person-card">
                        <div class="tile"></div>
                        <div class="details">
                            <h2 class="name"></h2>
                            <p class="city"></p>
                            <p class="email"></p>
                        </div>
                    </article>
                </div>
            </template>

            <nav id="pagination" aria-label="Page navigation" hidden>
                <ul class="pagination"></ul>
            </nav>

            <section class="state" id="paginator-state" aria-label="Paginator state" hidden>
                <h2>Paginator</h2>
                <dl></dl>
            </section>
        <?php endif; ?>
    </main>
</div>
