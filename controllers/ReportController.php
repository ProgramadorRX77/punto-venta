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
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Obtener datos para dashboard
     */
    public function getDashboardData()
    {
        try {
            $database = new Database();
            $conn = $database->getConnection();

            $today = date('Y-m-d');
            $weekAgo = date('Y-m-d', strtotime('-7 days'));
            $monthAgo = date('Y-m-d', strtotime('-30 days'));
            $year = date('Y');

            // 1. Ventas de los últimos 7 días
            $weeklyQuery = "SELECT 
                            CAST(created_at AS DATE) as date,
                            COUNT(*) as total_sales,
                            ISNULL(SUM(total), 0) as total_amount
                        FROM sales 
                        WHERE created_at >= :weekAgo 
                            AND is_void = 0
                        GROUP BY CAST(created_at AS DATE)
                        ORDER BY date ASC";

            $stmt = $conn->prepare($weeklyQuery);
            $stmt->bindParam(':weekAgo', $weekAgo);
            $stmt->execute();
            $weeklySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 2. Ventas por hora (hoy)
            $hourlyQuery = "SELECT 
                            DATEPART(hour, created_at) as hour,
                            COUNT(*) as total_sales,
                            ISNULL(SUM(total), 0) as total_amount
                        FROM sales 
                        WHERE CAST(created_at AS DATE) = :today 
                            AND is_void = 0
                        GROUP BY DATEPART(hour, created_at)
                        ORDER BY hour ASC";

            $stmt = $conn->prepare($hourlyQuery);
            $stmt->bindParam(':today', $today);
            $stmt->execute();
            $hourlySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 3. Productos más vendidos (top 5)
            $topProductsQuery = "SELECT TOP 5
                                p.name,
                                SUM(sd.quantity) as total_quantity
                            FROM sale_details sd
                            INNER JOIN products p ON sd.product_id = p.id
                            INNER JOIN sales s ON sd.sale_id = s.id
                            WHERE s.is_void = 0
                            GROUP BY p.name
                            ORDER BY total_quantity DESC";

            $stmt = $conn->prepare($topProductsQuery);
            $stmt->execute();
            $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 4. Ventas mensuales
            $monthlyQuery = "SELECT 
                            MONTH(created_at) as month,
                            COUNT(*) as total_sales,
                            ISNULL(SUM(total), 0) as total_amount
                        FROM sales 
                        WHERE YEAR(created_at) = :year 
                            AND is_void = 0
                        GROUP BY MONTH(created_at)
                        ORDER BY month ASC";

            $stmt = $conn->prepare($monthlyQuery);
            $stmt->bindParam(':year', $year);
            $stmt->execute();
            $monthlySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 5. Resumen de inventario
            $inventoryQuery = "SELECT 
                            COUNT(*) as total_products,
                            SUM(stock) as total_stock,
                            SUM(stock * price) as total_value,
                            COUNT(CASE WHEN stock <= min_stock THEN 1 END) as low_stock_products
                        FROM products 
                        WHERE is_active = 1";

            $stmt = $conn->prepare($inventoryQuery);
            $stmt->execute();
            $inventorySummary = $stmt->fetch(PDO::FETCH_ASSOC);

            // 6. Ventas de hoy
            $todayQuery = "SELECT 
                            COUNT(*) as total_sales,
                            ISNULL(SUM(total), 0) as total_amount
                        FROM sales 
                        WHERE CAST(created_at AS DATE) = :today 
                            AND is_void = 0";

            $stmt = $conn->prepare($todayQuery);
            $stmt->bindParam(':today', $today);
            $stmt->execute();
            $todaySummary = $stmt->fetch(PDO::FETCH_ASSOC);

            // 7. Productos con stock bajo
            $lowStockQuery = "SELECT TOP 10
                            id, code, name, stock, min_stock,
                            (min_stock - stock) as shortage
                        FROM products 
                        WHERE stock <= min_stock AND is_active = 1
                        ORDER BY stock ASC";

            $stmt = $conn->prepare($lowStockQuery);
            $stmt->execute();
            $lowStock = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'today' => $todaySummary ?: ['total_sales' => 0, 'total_amount' => 0],
                'weekly_sales' => $weeklySales,
                'monthly' => $monthlySales,
                'top_products' => $topProducts,
                'inventory' => $inventorySummary ?: ['total_products' => 0, 'total_stock' => 0, 'total_value' => 0, 'low_stock_products' => 0],
                'low_stock' => $lowStock,
                'sales_by_hour' => $hourlySales
            ];
        } catch (Exception $e) {
            error_log("Error en getDashboardData: " . $e->getMessage());
            return [
                'today' => ['total_sales' => 0, 'total_amount' => 0],
                'weekly_sales' => [],
                'monthly' => [],
                'top_products' => [],
                'inventory' => ['total_products' => 0, 'total_stock' => 0, 'total_value' => 0, 'low_stock_products' => 0],
                'low_stock' => [],
                'sales_by_hour' => []
            ];
        }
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
