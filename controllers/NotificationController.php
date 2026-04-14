<?php

/**
 * Controlador de Notificaciones
 * Archivo: controllers/NotificationController.php
 */

require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../config/session.php';

class NotificationController
{
    private $notification;
    private $mailer;

    public function __construct()
    {
        $this->notification = new Notification();
        $this->mailer = new Mailer();
        SessionManager::init();
    }

    /**
     * Verificar stock bajo y enviar alertas
     */
    public function checkLowStock()
    {
        require_once __DIR__ . '/../models/Product.php';
        $productModel = new Product();
        $lowStockProducts = $productModel->getLowStock();

        if (!empty($lowStockProducts)) {
            // Crear notificaciones
            $message = count($lowStockProducts) . " productos tienen stock bajo:\n";
            foreach ($lowStockProducts as $product) {
                $message .= "- {$product['name']}: {$product['stock']} unidades\n";
                $this->notification->create(
                    'low_stock',
                    'Stock Bajo',
                    "El producto {$product['name']} tiene stock bajo ({$product['stock']} unidades)",
                    $product
                );
            }

            // Enviar email
            if (NOTIFY_LOW_STOCK) {
                $this->mailer->sendLowStockAlert($lowStockProducts);
            }
        }

        return $lowStockProducts;
    }

    /**
     * Enviar reporte diario
     */
    public function sendDailyReport()
    {
        require_once __DIR__ . '/../models/Sale.php';
        require_once __DIR__ . '/../models/Product.php';

        $saleModel = new Sale();
        $productModel = new Product();

        $todaySales = $saleModel->getTodaySales();
        $lowStock = $productModel->getLowStock();
        $topProducts = $productModel->getAll(1, 5);

        $data = [
            'date' => date('d/m/Y'),
            'sales' => $todaySales,
            'low_stock' => $lowStock,
            'top_products' => $topProducts
        ];

        if (NOTIFY_DAILY_REPORT) {
            $this->mailer->sendDailyReport($data);
        }

        return $data;
    }

    /**
     * Notificar cierre de caja
     */
    public function notifyCashClosed($cashData)
    {
        $this->notification->create(
            'cash_closed',
            'Cierre de Caja',
            "Caja cerrada con total de RD$ " . number_format($cashData['closing_amount'], 2),
            $cashData
        );

        $this->mailer->sendCashClosedNotification($cashData);
    }

    /**
     * Notificar backup
     */
    public function notifyBackup($result)
    {
        $status = $result['success'] ? 'completado' : 'fallido';
        $this->notification->create(
            'backup',
            "Backup $status",
            $result['message'],
            $result
        );

        $this->mailer->sendBackupNotification($result);
    }

    /**
     * Notificar venta importante
     */
    public function notifyImportantSale($sale)
    {
        if ($sale['total'] >= NOTIFY_SALES_AMOUNT) {
            $this->notification->create(
                'important_sale',
                'Venta Importante',
                "Venta por RD$ " . number_format($sale['total'], 2) . " - Factura #{$sale['invoice_number']}",
                $sale
            );

            $this->mailer->sendImportantSaleAlert($sale);
        }
    }

    /**
     * Obtener notificaciones no leídas
     */
    public function getUnreadNotifications()
    {
        $userId = SessionManager::get('user_id');
        $isAdmin = SessionManager::isAdmin();

        $notifications = $this->notification->getUnread($isAdmin ? null : $userId);

        return [
            'count' => count($notifications),
            'notifications' => $notifications
        ];
    }

    /**
     * Marcar como leída
     */
    public function markAsRead($id)
    {
        return $this->notification->markAsRead($id);
    }

    /**
     * Marcar todas como leídas
     */
    public function markAllAsRead()
    {
        $userId = SessionManager::get('user_id');
        $isAdmin = SessionManager::isAdmin();

        return $this->notification->markAllAsRead($isAdmin ? null : $userId);
    }

    /**
     * Obtener historial de notificaciones
     */
    public function getHistory($page = 1, $limit = 20)
    {
        $offset = ($page - 1) * $limit;
        $notifications = $this->notification->getAll($limit, $offset);

        return [
            'notifications' => $notifications,
            'page' => $page,
            'limit' => $limit
        ];
    }
}
