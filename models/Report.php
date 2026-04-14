<?php

/**
 * Modelo de Reportes
 * Archivo: models/Report.php
 */

require_once __DIR__ . '/../config/database.php';

class Report
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener ventas por período
     */
    public function getSalesByPeriod($startDate, $endDate, $groupBy = 'day')
    {
        try {
            $query = "SELECT 
                        CAST(created_at AS DATE) as date,
                        COUNT(*) as total_sales,
                        SUM(total) as total_amount,
                        AVG(total) as average_ticket
                      FROM sales 
                      WHERE created_at BETWEEN '" . $startDate . "' AND '" . $endDate . "' 
                        AND is_void = 0
                      GROUP BY CAST(created_at AS DATE)
                      ORDER BY date ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getSalesByPeriod: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener productos más vendidos
     */
    public function getTopProducts($limit = 10, $startDate = null, $endDate = null)
    {
        try {
            $query = "SELECT TOP " . $limit . "
                        p.id,
                        p.code,
                        p.name,
                        p.price,
                        SUM(sd.quantity) as total_quantity,
                        SUM(sd.subtotal) as total_amount
                      FROM sale_details sd
                      INNER JOIN products p ON sd.product_id = p.id
                      INNER JOIN sales s ON sd.sale_id = s.id
                      WHERE s.is_void = 0";

            if ($startDate && $endDate) {
                $query .= " AND CAST(s.created_at AS DATE) BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
            }

            $query .= " GROUP BY p.id, p.code, p.name, p.price
                        ORDER BY total_quantity DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getTopProducts: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener resumen de ventas por mes
     */
    public function getMonthlySummary($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }

        try {
            $query = "SELECT 
                        MONTH(created_at) as month,
                        COUNT(*) as total_sales,
                        SUM(total) as total_amount,
                        SUM(CASE WHEN client_id IS NOT NULL THEN 1 ELSE 0 END) as sales_with_client,
                        SUM(CASE WHEN client_id IS NULL THEN 1 ELSE 0 END) as sales_without_client
                      FROM sales 
                      WHERE YEAR(created_at) = " . $year . " 
                        AND is_void = 0
                      GROUP BY MONTH(created_at)
                      ORDER BY month ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getMonthlySummary: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener resumen de inventario
     */
    public function getInventorySummary()
    {
        try {
            $query = "SELECT 
                        COUNT(*) as total_products,
                        SUM(stock) as total_stock,
                        SUM(stock * price) as total_value,
                        COUNT(CASE WHEN stock <= min_stock THEN 1 END) as low_stock_products,
                        COUNT(CASE WHEN stock = 0 THEN 1 END) as out_of_stock
                      FROM products 
                      WHERE is_active = 1";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getInventorySummary: " . $e->getMessage());
            return [
                'total_products' => 0,
                'total_stock' => 0,
                'total_value' => 0,
                'low_stock_products' => 0,
                'out_of_stock' => 0
            ];
        }
    }

    /**
     * Obtener productos con stock bajo
     */
    public function getLowStockProducts($limit = 20)
    {
        try {
            $query = "SELECT TOP " . $limit . "
                        id, code, name, price, stock, min_stock,
                        (min_stock - stock) as shortage
                      FROM products 
                      WHERE stock <= min_stock AND is_active = 1
                      ORDER BY stock ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getLowStockProducts: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener ventas por hora del día
     */
    public function getSalesByHour($date = null)
    {
        if (!$date) {
            $date = date('Y-m-d');
        }

        try {
            $query = "SELECT 
                        DATEPART(hour, created_at) as hour,
                        COUNT(*) as total_sales,
                        SUM(total) as total_amount
                      FROM sales 
                      WHERE CAST(created_at AS DATE) = '" . $date . "' 
                        AND is_void = 0
                      GROUP BY DATEPART(hour, created_at)
                      ORDER BY hour ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getSalesByHour: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener ventas por usuario (vendedor)
     */
    public function getSalesByUser($startDate, $endDate)
    {
        try {
            $query = "SELECT 
                        u.id,
                        u.full_name,
                        COUNT(s.id) as total_sales,
                        SUM(s.total) as total_amount,
                        AVG(s.total) as average_ticket
                      FROM sales s
                      INNER JOIN users u ON s.user_id = u.id
                      WHERE s.created_at BETWEEN '" . $startDate . "' AND '" . $endDate . "' 
                        AND s.is_void = 0
                      GROUP BY u.id, u.full_name
                      ORDER BY total_amount DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getSalesByUser: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener resumen diario
     */
    public function getDailySummary($date = null)
    {
        if (!$date) {
            $date = date('Y-m-d');
        }

        try {
            $query = "SELECT 
                        COUNT(*) as total_sales,
                        SUM(total) as total_amount,
                        COUNT(DISTINCT user_id) as active_sellers,
                        SUM(CASE WHEN client_id IS NOT NULL THEN 1 ELSE 0 END) as sales_with_client
                      FROM sales 
                      WHERE CAST(created_at AS DATE) = '" . $date . "' 
                        AND is_void = 0";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $summary = $stmt->fetch(PDO::FETCH_ASSOC);

            // Obtener productos más vendidos del día
            $query = "SELECT TOP 5
                        p.name,
                        SUM(sd.quantity) as total_quantity
                      FROM sale_details sd
                      INNER JOIN sales s ON sd.sale_id = s.id
                      INNER JOIN products p ON sd.product_id = p.id
                      WHERE CAST(s.created_at AS DATE) = '" . $date . "' 
                        AND s.is_void = 0
                      GROUP BY p.name
                      ORDER BY total_quantity DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $summary['top_products'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $summary;
        } catch (PDOException $e) {
            error_log("Error en getDailySummary: " . $e->getMessage());
            return [
                'total_sales' => 0,
                'total_amount' => 0,
                'active_sellers' => 0,
                'sales_with_client' => 0,
                'top_products' => []
            ];
        }
    }
}
