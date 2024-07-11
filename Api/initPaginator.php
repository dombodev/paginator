<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__.'/../vendor/autoload.php');
// include_once(__DIR__.'/../config/ajax_common.php'); // required since it's ajax accessible hence __autoloader may not be triggered

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();


// use Paginator\Classes\DataSource as DataSource;
// use Paginator\Classes\Paginator as Paginator;
use Paginator\Classes\DataSource;
use Paginator\Classes\Paginator;

// Ajax data
if(isset($_POST)){
    // var_dump(array_keys($_POST)); die();
    // var_dump(json_decode($_POST['ajaxData']), true); die();

    $data = json_decode($_POST['ajaxData'], true) ?? [];
    $currentPageUrl = $_POST['ajaxCurrentUrl'];
    $dataSourceType = $_POST['ajaxDataSourceType'];
}

// Create a new Paginator
$dataSource = new DataSource($dataSourceType);

$paginator = new Paginator($dataSource);
$paginator->setDataSourceData($data);
$paginator->setCurrentPage($currentPageUrl);

$response = [
    'next_page' => $paginator->getNextPage($currentPageUrl, FALSE),
    'last_page' => $paginator->getNextPage($currentPageUrl, TRUE),
    'current_page' => $paginator->getCurrentPage(),
    'previous_page' => $paginator->getPreviousPage($currentPageUrl),
    'get_page_1' => $paginator->getCurrentPage(1, $currentPageUrl, true),
    'get_page_2' => $paginator->getCurrentPage(2, $currentPageUrl, true),
    'get_page_current' => $paginator->getCurrentPage(false, $currentPageUrl, true),
    'total_pages' => $paginator->getTotalPages(),
    'total_rows' => $paginator->getTotalRows(),
    'total_items_per_row' => $paginator->getTotalItemsPerRow(),
    'total_items' => $paginator->getDataSourceDataSize(),
    'current_page_images_offset' => $paginator->getCurrentPageImageOffset($currentPageUrl),
    'dataSource_type' => $paginator->getDataSourceType(),
    'dataSource_data' => $paginator->getDataSourceData()
];

echo json_encode($response);
