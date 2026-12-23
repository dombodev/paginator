<?php

// Encoded for a <script> block, so a value can never close the tag or break out of the string
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR;

// The file time in the URL makes browsers fetch a changed file instead of a cached copy
$versioned = fn (string $file): string => $file . '?v=' . filemtime(__DIR__ . '/../../public/' . $file);

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Paginator: one paginator, three data sources</title>
    <meta name="description" content="A hand-written PHP paginator working over a REST API, MySQL and generated data.">
    <meta name="theme-color" content="#10151c">
    <link rel="icon" type="image/png" href="images/wrench_favicon.png">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >
    <link rel="stylesheet" href="<?= $versioned('styles/styles.css') ?>">

    <script>
        var apiHomeURL = <?= json_encode($apiHomeURL ?? '', $jsonFlags) ?>;
        var randomDataApiURL = <?= json_encode($randomDataApiURL ?? '', $jsonFlags) ?>;
    </script>
    <script defer
        src="https://cdn.jsdelivr.net/npm/jquery@3.8.0/dist/jquery.min.js"
        integrity="sha384-y+mmtWM/UTOfSHNDviSCB4KK3sjOB+d26CdhTfXdfo+iil53SyrMmplvPuHHGfaD"
        crossorigin="anonymous"
    ></script>
    <script defer src="<?= $versioned('js/custom.js') ?>"></script>
</head>
<body>
