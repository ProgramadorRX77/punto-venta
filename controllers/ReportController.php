<?php

/**
 * Controlador de Reportes
 * Archivo: controllers/ReportController.php
 */

require_once __DIR__ . '/../models/Report.php';
require_once __DIR__ . '/../config/session.php';

class ReportController
{
    private $report;

    public function __construct()
    {
        $this->report = new Report();
        SessionManager::init();

        // Verificar que sea administrador
        if (!SessionManager::isAdmin()) {
            header('Location: /practicas/ferreteria/views/login/index.php');
            exit();
        }
    }

    /**
     * Obtener datos para dashboard
     */
    public function getDashboardData()
    {
        $today = date('Y-m-d');
        $weekAgo = date('Y-m-d', strtotime('-7 days'));
        $monthAgo = date('Y-m-d', strtotime('-30 days'));

        // Datos de hoy
        $todaySummary = $this->report->getDailySummary($today);

        // Datos de la semana
        $weeklySales = $this->report->getSalesByPeriod($weekAgo, $today);

        // Datos del mes
        $monthlySummary = $this->report->getMonthlySummary();

        // Productos más vendidos
        $topProducts = $this->report->getTopProducts(5);

        // Resumen de inventario
        $inventorySummary = $this->report->getInventorySummary();

        // Stock bajo
        $lowStock = $this->report->getLowStockProducts(10);

        // Ventas por hora (hoy)
        $salesByHour = $this->report->getSalesByHour($today);

        return [
            'today' => $todaySummary,
            'weekly_sales' => $weeklySales,
            'monthly' => $monthlySummary,
            'top_products' => $topProducts,
            'inventory' => $inventorySummary,
            'low_stock' => $lowStock,
            'sales_by_hour' => $salesByHour
        ];
    }

    /**
     * Obtener reporte de ventas
     */
    public function getSalesReport($startDate, $endDate, $format = 'json')
    {
        $sales = $this->report->getSalesByPeriod($startDate, $endDate);
        $topProducts = $this->report->getTopProducts(10, $startDate, $endDate);
        $salesByUser = $this->report->getSalesByUser($startDate, $endDate);

        $data = [
            'period' => [
                'start' => $startDate,
                'end' => $endDate
            ],
            'sales' => $sales,
            'top_products' => $topProducts,
            'sales_by_user' => $salesByUser,
            'summary' => [
                'total_sales' => array_sum(array_column($sales, 'total_sales')),
                'total_amount' => array_sum(array_column($sales, 'total_amount')),
                'average_ticket' => array_sum(array_column($sales, 'total_amount')) /
                    (array_sum(array_column($sales, 'total_sales')) ?: 1)
            ]
        ];

        if ($format === 'json') {
            return $data;
        } else {
            return $this->exportToExcel($data);
        }
    }

    /**
     * Obtener reporte de inventario - CORREGIDO
     */
    public function getInventoryReport()
    {
        $summary = $this->report->getInventorySummary();
        $lowStock = $this->report->getLowStockProducts(50);

        return [
            'summary' => $summary,
            'low_stock' => $lowStock,
            'movements' => [] // Movimientos opcional
        ];
    }

    /**
     * Exportar a Excel (CSV)
     */
    public function exportToExcel($data, $filename = 'reporte')
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename . '_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');

        // Agregar BOM para UTF-8
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Escribir datos según el tipo
        if (isset($data['sales'])) {
            fputcsv($output, ['Fecha', 'Ventas', 'Monto Total', 'Ticket Promedio']);
            foreach ($data['sales'] as $row) {
                fputcsv($output, [
                    $row['date'],
                    $row['total_sales'],
                    $row['total_amount'],
                    $row['average_ticket']
                ]);
            }

            fputcsv($output, []);
            fputcsv($output, ['Resumen']);
            fputcsv($output, ['Total Ventas', 'Monto Total', 'Ticket Promedio']);
            fputcsv($output, [
                $data['summary']['total_sales'],
                $data['summary']['total_amount'],
                $data['summary']['average_ticket']
            ]);
        }

        fclose($output);
        exit();
    }

    /**
     * Obtener productos más vendidos
     */
    public function getTopProducts($limit = 10)
    {
        return $this->report->getTopProducts($limit);
    }

    /**
     * Obtener resumen del inventario
     */
    public function getInventorySummary()
    {
        return $this->report->getInventorySummary();
    }
}
