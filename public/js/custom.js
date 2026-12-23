$(document).ready(function () {
    initDataCall();
});

// External Resource API ajax collect data
function restApiCall()
{
    $.ajax({
        type: "GET",
        url: randomDataApiURL,
        dataType: "json",
        timeout: 10000
    })
    .done(function (response) {
        initiatePaginator(response.results || []);
    })
    .fail(function () {
        showError(
            'The external REST API did not respond. The other two sources run locally.',
            'Use the database instead',
            '?dataSource=database'
        );
    });
}

// Collect our data from the API | local | database sources and fill the html DOM with the data
function initiatePaginator(rawApiData)
{
    var currentUrl = new URL(document.location);
    var apiData = rawApiData !== undefined ? rawApiData : {};

    $.ajax({
        type: "POST",
        url: apiHomeURL + "initPaginator.php",
        dataType: "json",
        data: {
            "ajaxData": JSON.stringify(apiData),
            "ajaxDataSourceType": currentUrl.searchParams.get('dataSource'),
            "ajaxCurrentUrl": currentUrl.href
        }
    })
    .done(function (paginator) {
        // The paginator rejects unknown or malformed query parameters by returning no page
        if (paginator.current_page === null) {
            showError(
                'The address contains a parameter the paginator does not accept.',
                'Go to page 1',
                '?dataSource=' + encodeURIComponent(currentUrl.searchParams.get('dataSource'))
            );
            return;
        }

        var search = (currentUrl.searchParams.get('search') || '').trim();

        if (paginator.total_items === 0 && search !== '') {
            currentUrl.searchParams.delete('search');
            currentUrl.searchParams.delete('page');
            showError(
                'No name or email contains "' + search + '".',
                'Clear the search',
                currentUrl.href,
                'No matches'
            );
            return;
        }

        if (paginator.total_items === 0) {
            showError('This data source has no records.', 'Try again', currentUrl.href);
            return;
        }

        setContentHtmlDom(paginator);
        setPaginatorHtmlDom(paginator);
        setStateHtmlDom(paginator);
    })
    .fail(function () {
        showError('The server could not read this data source.', 'Try again', currentUrl.href);
    });
}

// Fill one card per record of the current page
function setContentHtmlDom(paginator)
{
    var offset = paginator.current_page_images_offset;
    var records = paginator.page_data;
    var template = document.getElementById('card-template');

    var cards = records.map(function (record, index) {
        var card = $(template.content.cloneNode(true));
        var name = [record.first_name, record.last_name].filter(Boolean).join(' ') || 'Unnamed';

        card.find('.name').text(name);
        card.find('.city').text(record.address.city);
        card.find('.email').text(record.email).attr('title', record.email);
        setAvatar(card.find('.tile'), record.avatar, name, index);

        return card;
    });

    $('#cards').empty().append(cards).attr('aria-busy', 'false');
    $('#result-count').text(
        'Showing ' + (offset + 1) + '–' + (offset + records.length) + ' of ' + paginator.total_items
    );
}

// The record's own picture, or its initials when there is none or it fails to load
function setAvatar(tile, avatar, name, index)
{
    var showInitials = function () {
        var initials = name.split(' ').map(function (word) {
            return word.charAt(0);
        }).join('').slice(0, 2).toUpperCase();

        // Shift by one on every row of four, so the colours don't line up as columns
        var tint = (index + Math.floor(index / 4)) % 4;

        tile.empty().attr('aria-hidden', 'true').addClass('tint-' + tint).text(initials);
    };

    if (!avatar) {
        showInitials();
        return;
    }

    $('<img>', { alt: 'Avatar of ' + name, loading: 'lazy' })
        .on('error', showInitials)
        .attr('src', avatar)
        .appendTo(tile);
}

// Build the pagination links from the urls and page numbers the paginator returned
function setPaginatorHtmlDom(paginator)
{
    var current = paginator.current_page;
    var total = paginator.total_pages;
    var isFirst = current <= 1;
    var isLast = current >= total;
    var items = [
        pageItem('First', paginator.get_page_1, { disabled: isFirst, className: 'edge' }),
        stepItem('Previous', '‹', paginator.previous_page, isFirst)
    ];

    getVisiblePages(current, total).forEach(function (page, index, pages) {
        if (index > 0 && page - pages[index - 1] > 1) {
            items.push(pageItem('…', null, { className: 'gap', disabled: true }));
        }

        items.push(pageItem(page, getPageUrl(paginator.get_page_1, page), { active: page === current }));
    });

    items.push(
        stepItem('Next', '›', paginator.next_page, isLast),
        pageItem('Last', paginator.last_page, { disabled: isLast, className: 'edge' })
    );

    $('.pagination').empty().append(items);
    $('#pagination').prop('hidden', false);
}

// First, last, and the current page with its neighbours
function getVisiblePages(current, total)
{
    return [1, current - 1, current, current + 1, total].filter(function (page, index, pages) {
        return page >= 1 && page <= total && pages.indexOf(page) === index;
    });
}

function getPageUrl(firstPageUrl, page)
{
    var url = new URL(firstPageUrl, document.location);
    url.searchParams.set('page', page);

    return url.pathname + url.search;
}

function pageItem(label, href, options)
{
    var item = $('<li>', { 'class': 'page-item' }).addClass(options.className);
    var link = options.disabled ? $('<span>') : $('<a>', { href : href });

    link.addClass('page-link').text(label).appendTo(item);

    if (options.active) {
        item.addClass('active');
        link.attr('aria-current', 'page');
    }

    return item.toggleClass('disabled', Boolean(options.disabled));
}

// Previous | Next: a word on wide screens, an arrow on a phone
function stepItem(label, arrow, href, disabled)
{
    var item = pageItem('', href, { disabled: disabled, className: 'step' });

    item.children('.page-link').append(
        $('<span>', { 'class': 'long', text: label }),
        $('<span>', { 'class': 'short', 'aria-hidden': 'true', text: arrow })
    );

    return item;
}

// Show what the PHP Paginator class returned for this page
function setStateHtmlDom(paginator)
{
    var state = {
        current_page: paginator.current_page,
        total_pages: paginator.total_pages,
        offset: paginator.current_page_images_offset,
        per_page: getItemsPerPage(paginator),
        source: paginator.dataSource_type
    };

    $('#paginator-state dl').empty().append(Object.keys(state).map(function (key) {
        return $('<div>').append($('<dt>').text(key), $('<dd>').text(state[key]));
    }));
    $('#paginator-state').prop('hidden', false);
}

function getItemsPerPage(paginator)
{
    return paginator.total_rows * paginator.total_items_per_row;
}

function showError(text, actionLabel, actionUrl, title)
{
    if (title) {
        $('#error-title').text(title);
    }

    $('#cards').empty().attr('aria-busy', 'false');
    $('#error-text').text(text);
    $('#error-action').text(actionLabel).attr('href', actionUrl);
    $('#error-message').prop('hidden', false);
}

// Init the call, so we can have base dataSource
function initDataCall()
{
    var urlDatasource = new URL(document.location).searchParams.get('dataSource');

    if (urlDatasource === 'restapi') {
        restApiCall();
    } else if (urlDatasource === 'database' || urlDatasource === 'defaultData') {
        initiatePaginator();
    }
}
