<?php

use Classes\Base;
use Classes\Paginator;

/** @var Base $base */

$dataSources = [
    'restapi' => 'REST API',
    'database' => 'Database',
    'defaultData' => 'Default',
];

$requestedSource = $_GET['dataSource'] ?? '';
$activeSource = is_string($requestedSource) && isset($dataSources[$requestedSource]) ? $requestedSource : '';

// A size that is not offered highlights nothing; the paginator then rejects the address
$requestedSize = $_GET['perPage'] ?? (string) Paginator::PAGE_SIZES[0];
$activeSize = in_array($requestedSize, array_map('strval', Paginator::PAGE_SIZES), true)
    ? (int) $requestedSize
    : null;

$requestedSearch = $_GET['search'] ?? '';
$activeSearch = is_string($requestedSearch) ? trim($requestedSearch) : '';
$requestedSort = $_GET['sort'] ?? '';
$activeSort = in_array($requestedSort, Paginator::SORTS, true) ? $requestedSort : '';
$sortLabels = ['' => 'Original order', 'name' => 'Name A–Z', 'nameDesc' => 'Name Z–A'];

// What a visitor chose stays in every link; defaults are left out of the address
$choices = array_filter([
    'perPage' => $activeSize === Paginator::PAGE_SIZES[0] ? '' : (string) $activeSize,
    'search' => $activeSearch,
    'sort' => $activeSort,
], fn (string $value): bool => $value !== '');
$link = fn (array $parameters): string => htmlspecialchars('?' . http_build_query($parameters));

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
            <nav class="segmented sources" aria-label="Data source">
                <?php foreach ($dataSources as $source => $label) : ?>
                    <a href="<?= $link(['dataSource' => $source] + $choices) ?>"
                        <?= $source === $activeSource ? 'class="active" aria-current="true"' : '' ?>
                    ><?= $label ?></a>
                <?php endforeach; ?>
            </nav>
            <p class="result-count" id="result-count" role="status"></p>
            <?php if ($activeSource !== '') : ?>
                <nav class="page-sizes" aria-label="Records per page">
                    <span aria-hidden="true">Per page</span>
                    <div class="segmented">
                        <?php foreach (Paginator::PAGE_SIZES as $size) : ?>
                            <a href="<?= $link(['dataSource' => $activeSource, 'perPage' => $size] + $choices) ?>"
                                <?= $size === $activeSize ? 'class="active" aria-current="true"' : '' ?>
                            ><?= $size ?></a>
                        <?php endforeach; ?>
                    </div>
                </nav>
            <?php endif; ?>
        </div>

        <?php if ($activeSource !== '') : ?>
            <form class="filters" method="get" role="search">
                <input type="hidden" name="dataSource" value="<?= $activeSource ?>">
                <?php if (isset($choices['perPage'])) : ?>
                    <input type="hidden" name="perPage" value="<?= $choices['perPage'] ?>">
                <?php endif; ?>
                <div class="field field-search">
                    <label for="search">Name or email</label>
                    <input type="search" id="search" name="search" maxlength="<?= Paginator::SEARCH_MAX_LENGTH ?>"
                        value="<?= htmlspecialchars($activeSearch) ?>" autocomplete="off">
                </div>
                <div class="field">
                    <label for="sort">Sort by</label>
                    <select id="sort" name="sort">
                        <?php foreach ($sortLabels as $sort => $label) : ?>
                            <option value="<?= $sort ?>"<?= $sort === $activeSort ? ' selected' : '' ?>
                            ><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit">Apply</button>
                <?php if ($activeSearch !== '' || $activeSort !== '') : ?>
                    <a class="filters-clear" href="<?= $link(array_diff_key(
                        ['dataSource' => $activeSource] + $choices,
                        ['search' => true, 'sort' => true]
                    )) ?>">Clear</a>
                <?php endif; ?>
            </form>
        <?php endif; ?>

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
                <h2 id="error-title">Couldn't load this page</h2>
                <p id="error-text"></p>
                <a class="btn-retry" id="error-action" href=""></a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3" id="cards" aria-busy="true">
                <?php for ($i = 0; $i < ($activeSize ?? Paginator::PAGE_SIZES[0]); $i++) : ?>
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
