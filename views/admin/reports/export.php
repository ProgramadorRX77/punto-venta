<?php
require_once __DIR__ . '/../../../controllers/ReportController.php';

$reportController = new ReportController();
$type = $_GET['type'] ?? '';
$startDate = $_GET['start'] ?? date('Y-m-d', strtotime('-30 days'));
$endDate = $_GET['end'] ?? date('Y-m-d');

switch ($type) {
    case 'sales':
        $reportController->getSalesReport($startDate, $endDate, 'excel');
        break;
    case 'inventory':
        $data = $reportController->getInventoryReport();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=inventario_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Resumen
        fputcsv($output, ['RESUMEN DE INVENTARIO']);
        fputcsv($output, ['Total Productos', $data['summary']['total_products']]);
        fputcsv($output, ['Total Unidades', $data['summary']['total_stock']]);
        fputcsv($output, ['Valor Inventario', $data['summary']['total_value']]);
        fputcsv($output, ['Productos Stock Bajo', $data['summary']['low_stock_products']]);
        fputcsv($output, ['Productos Agotados', $data['summary']['out_of_stock']]);
        fputcsv($output, []);

        // Productos con stock bajo
        fputcsv($output, ['PRODUCTOS CON STOCK BAJO']);
        fputcsv($output, ['Código', 'Producto', 'Stock Actual', 'Stock Mínimo', 'Faltante']);
        foreach ($data['low_stock'] as $product) {
            fputcsv($output, [
                $product['code'],
                $product['name'],
                $product['stock'],
                $product['min_stock'],
                $product['shortage']
            ]);
        }

        fclose($output);
        break;

    default:
        header('Location: index.php');
        break;
}
