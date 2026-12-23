<?php

require_once(__DIR__ . '/../../config/bootstrap.php');

use Classes\DataSource;
use Classes\Paginator;

// Ajax data
if (isset($_POST['ajaxData'], $_POST['ajaxCurrentUrl'], $_POST['ajaxDataSourceType'])) {
    $data = json_decode($_POST['ajaxData'], true) ?? [];
    $currentPageUrl = $_POST['ajaxCurrentUrl'];
    $dataSourceType = $_POST['ajaxDataSourceType'];

    try {
        // Create a new Paginator
        $dataSource = new DataSource($dataSourceType);

        $paginator = new Paginator($dataSource);
        $paginator->setDataSourceData($data);
        $paginator->setCurrentPage($currentPageUrl);

        // Only the records of the requested page are sent; a rejected page has no offset
        $offset = $paginator->getCurrentPageImageOffset($currentPageUrl);
        $perPage = (int) $paginator->getTotalRows() * $paginator->getTotalItemsPerRow();
        $pageData = $offset === null
            ? []
            : array_slice($paginator->getDataSourceData(), (int) $offset, $perPage);

        $response = [
            'next_page' => $paginator->getNextPage($currentPageUrl, false),
            'last_page' => $paginator->getNextPage($currentPageUrl, true),
            'current_page' => $paginator->getCurrentPage(),
            'previous_page' => $paginator->getPreviousPage($currentPageUrl),
            'get_page_1' => $paginator->getCurrentPage(1, $currentPageUrl, true),
            'get_page_2' => $paginator->getCurrentPage(2, $currentPageUrl, true),
            'get_page_current' => $paginator->getCurrentPage(0, $currentPageUrl, true),
            'total_pages' => $paginator->getTotalPages(),
            'total_rows' => $paginator->getTotalRows(),
            'total_items_per_row' => $paginator->getTotalItemsPerRow(),
            'total_items' => $paginator->getDataSourceDataSize(),
            'current_page_images_offset' => $offset,
            'dataSource_type' => $paginator->getDataSourceType(),
            'page_data' => $pageData
        ];

        echo json_encode($response);
    } catch (\Throwable $e) {
        // The detail goes to the server log only: it can name the database host and user
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => [
                'code' => 'data_source_unavailable',
                'message' => 'The data source could not be read.',
            ],
        ]);
    }
}
