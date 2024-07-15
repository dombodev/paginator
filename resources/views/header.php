<?php

    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Data Pagination</title>
        <link rel="icon" type="image/png" href="public/images/wrench_favicon.png">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD"
            crossorigin="anonymous"
        >
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>


        <script>
            var apiHomeURL = "' . ($apiHomeURL  ??  '') . '";
            var randomDataApiURL = "' . ( $randomDataApiURL ?? '') . '";
            var assetsPath = "' . ($assetsPath ?? '')  . '";
        </script>

        <script type="text/javascript" src="public/js/custom.js"></script>

        <link rel="stylesheet" href= "public/styles/styles.css" type="text/css">
    </head>
    <body>';
