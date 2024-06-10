<?php

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Env variables for ajax requests
$apiHomeURL = $_ENV['API_HOME_URL'];
$randomDataApiURL = $_ENV['RANDOM_DATA_API_URL'];
$assetsPath = $_ENV['APP_ASSETS_PATH'];

use Paginator\Classes\Base;

$base = Base::getInstance();


 ?>
    <!-- Header -->
    <?php include ($base->getTemplatesPath('header')); ?>

    <!-- Content -->
    <?php include ($base->getTemplatesPath('content')); ?>

    <!-- Footer -->
   <?php include( $base->getTemplatesPath('footer') );
