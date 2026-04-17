<?php

/**
 * Controlador de Caja
 * Archivo: controllers/CashController.php
 */

require_once __DIR__ . '/../models/CashRegister.php';
require_once __DIR__ . '/../config/session.php';

class CashController
{
    private $cashRegister;

    public function __construct()
    {
        $this->cashRegister = new CashRegister();
        SessionManager::init();

        // Verificar autenticación
        if (!SessionManager::isAuthenticated()) {
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Abrir caja
     */
    public function openCashier($openingAmount, $notes = '')
    {
        $userId = SessionManager::get('user_id');

        // Verificar que el usuario existe
        if (!$userId) {
            $db = new Database();
            $conn = $db->getConnection();
            $query = "SELECT TOP 1 id FROM users WHERE role = 'admin'";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $userId = $user['id'];
            SessionManager::set('user_id', $userId);
        }

        // Verificar si ya hay caja abierta
        if ($this->cashRegister->hasOpenCashier()) {
            return [
                'success' => false,
                'message' => 'Ya hay una caja abierta para hoy'
            ];
        }

        if ($openingAmount < 0) {
            return [
                'success' => false,
                'message' => 'El monto inicial no puede ser negativo'
            ];
        }

        return $this->cashRegister->open($userId, $openingAmount, $notes);
    }

    /**
     * Obtener estado de caja
     */
    public function getCashierStatus()
    {
        $cashier = $this->cashRegister->getOpenCashier();
        $dailySummary = $this->cashRegister->getDailySummary();

        if ($cashier) {
            $expectedAmount = $cashier['opening_amount'] +
                ($cashier['cash_sales'] ?? 0) -
                ($cashier['expenses'] ?? 0);

            return [
                'is_open' => true,
                'cashier' => $cashier,
                'expected' => $expectedAmount,
                'daily_summary' => $dailySummary
            ];
        } else {
            return [
                'is_open' => false,
                'daily_summary' => $dailySummary
            ];
        }
    }

    /**
     * Registrar gasto
     */
    public function addExpense($amount, $description)
    {
        $cashier = $this->cashRegister->getOpenCashier();

        if (!$cashier) {
            return [
                'success' => false,
                'message' => 'No hay una caja abierta'
            ];
        }

        if ($amount <= 0) {
            return [
                'success' => false,
                'message' => 'El monto debe ser mayor a 0'
            ];
        }

        if ($amount > $cashier['cash_sales']) {
            return [
                'success' => false,
                'message' => 'No hay suficiente efectivo en caja'
            ];
        }

        $result = $this->cashRegister->addExpense($cashier['id'], $amount, $description, SessionManager::get('user_id'));

        if ($result) {
            return [
                'success' => true,
                'message' => 'Gasto registrado exitosamente'
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al registrar el gasto'
        ];
    }

    /**
     * Cerrar caja
     */
    public function closeCashier($closingAmount, $notes = '')
    {
        $cashier = $this->cashRegister->getOpenCashier();

        if (!$cashier) {
            return [
                'success' => false,
                'message' => 'No hay una caja abierta para cerrar'
            ];
        }

        $result = $this->cashRegister->close($cashier['id'], $closingAmount, $notes, SessionManager::get('user_id'));

        return $result;
    }

    /**
     * Obtener historial
     */
    public function getHistory($page = 1, $limit = 20, $startDate = null, $endDate = null)
    {
        $offset = ($page - 1) * $limit;
        $history = $this->cashRegister->getHistoryWithFilters($limit, $offset, $startDate, $endDate);
        $total = $this->cashRegister->getTotalCountWithFilters($startDate, $endDate);

        return [
            'history' => $history,
            'total' => $total,
            'pages' => ceil($total / $limit),
            'current_page' => $page,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
    }

    /**
     * Actualizar ventas en caja
     */
    public function updateSales($saleId, $paymentMethod, $amount)
    {
        return $this->cashRegister->updateSales($saleId, $paymentMethod, $amount);
    }

    /**
     * Exportar historial de caja a Excel (CSV)
     */
    public function exportHistory($startDate = null, $endDate = null)
    {
        $history = $this->cashRegister->getHistoryWithFilters(10000, 0, $startDate, $endDate);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=historial_caja_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Título del reporte
        fputcsv($output, ['HISTORIAL DE CAJA']);
        fputcsv($output, ['Fecha de generación: ' . date('d/m/Y H:i:s')]);
        if ($startDate && $endDate) {
            fputcsv($output, ['Período: ' . date('d/m/Y', strtotime($startDate)) . ' al ' . date('d/m/Y', strtotime($endDate))]);
        }
        fputcsv($output, []);

        // Encabezados
        fputcsv($output, [
            'ID',
            'FECHA APERTURA',
            'USUARIO',
            'MONTO INICIAL',
            'VENTAS EFECTIVO',
            'VENTAS TARJETA',
            'TRANSFERENCIAS',
            'GASTOS',
            'EFECTIVO ESPERADO',
            'MONTO CIERRE',
            'DIFERENCIA',
            'FECHA CIERRE',
            'ESTADO'
        ]);

        // Datos
        foreach ($history as $record) {
            $diferencia = $record['closing_amount'] - $record['expected_amount'];
            fputcsv($output, [
                $record['id'],
                date('d/m/Y H:i:s', strtotime($record['opening_date'])),
                $record['user_name'],
                number_format($record['opening_amount'], 2),
                number_format($record['cash_sales'], 2),
                number_format($record['card_sales'], 2),
                number_format($record['transfer_sales'], 2),
                number_format($record['expenses'], 2),
                number_format($record['expected_amount'], 2),
                number_format($record['closing_amount'], 2),
                number_format($diferencia, 2),
                $record['closing_date'] ? date('d/m/Y H:i:s', strtotime($record['closing_date'])) : '',
                $record['status'] == 'closed' ? 'Cerrada' : 'Abierta'
            ]);
        }

        fclose($output);
        exit();
    }

    /**
     * Exportar historial de caja a Excel con formato HTML
     */
    public function exportHistoryHTML($startDate = null, $endDate = null)
    {
        $history = $this->cashRegister->getHistoryWithFilters(10000, 0, $startDate, $endDate);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=historial_caja_' . date('Y-m-d') . '.xls');

        echo '<html>';
        echo '<head>';
        echo '<meta charset="UTF-8">';
        echo '<title>Historial de Caja</title>';
        echo '<style>';
        echo 'body { font-family: Arial, sans-serif; }';
        echo 'h1 { color: #1e293b; text-align: center; }';
        echo 'table { border-collapse: collapse; width: 100%; margin-top: 20px; }';
        echo 'th { background: #3b82f6; color: white; padding: 10px; border: 1px solid #ddd; }';
        echo 'td { padding: 8px; border: 1px solid #ddd; }';
        echo '.total-row { background: #f1f5f9; font-weight: bold; }';
        echo '.positive { color: #10b981; }';
        echo '.negative { color: #ef4444; }';
        echo '</style>';
        echo '</head>';
        echo '<body>';

        echo '<h1>HISTORIAL DE CAJA</h1>';
        echo '<p><strong>Fecha de generación:</strong> ' . date('d/m/Y H:i:s') . '</p>';
        if ($startDate && $endDate) {
            echo '<p><strong>Período:</strong> ' . date('d/m/Y', strtotime($startDate)) . ' al ' . date('d/m/Y', strtotime($endDate)) . '</p>';
        }

        echo '<table>';
        echo '<thead><tr>';
        echo '<th>ID</th><th>Fecha Apertura</th><th>Usuario</th><th>Monto Inicial</th>';
        echo '<th>Ventas Efectivo</th><th>Ventas Tarjeta</th><th>Transferencias</th>';
        echo '<th>Gastos</th><th>Efectivo Esperado</th><th>Monto Cierre</th><th>Diferencia</th>';
        echo '<th>Fecha Cierre</th><th>Estado</th>';
        echo '</tr></thead><tbody>';

        foreach ($history as $record) {
            $diferencia = $record['closing_amount'] - $record['expected_amount'];
            $diffClass = $diferencia >= 0 ? 'positive' : 'negative';

            echo '<tr>';
            echo '<td>' . $record['id'] . '</td>';
            echo '<td>' . date('d/m/Y H:i:s', strtotime($record['opening_date'])) . '</td>';
            echo '<td>' . htmlspecialchars($record['user_name']) . '</td>';
            echo '<td align="right">' . number_format($record['opening_amount'], 2) . '</td>';
            echo '<td align="right">' . number_format($record['cash_sales'], 2) . '</td>';
            echo '<td align="right">' . number_format($record['card_sales'], 2) . '</td>';
            echo '<td align="right">' . number_format($record['transfer_sales'], 2) . '</td>';
            echo '<td align="right">' . number_format($record['expenses'], 2) . '</td>';
            echo '<td align="right"><strong>' . number_format($record['expected_amount'], 2) . '</strong></td>';
            echo '<td align="right">' . number_format($record['closing_amount'], 2) . '</td>';
            echo '<td align="right" class="' . $diffClass . '">' . number_format($diferencia, 2) . '</td>';
            echo '<td>' . ($record['closing_date'] ? date('d/m/Y H:i:s', strtotime($record['closing_date'])) : '-') . '</td>';
            echo '<td>' . ($record['status'] == 'closed' ? 'Cerrada' : 'Abierta') . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        echo '</body></html>';
        exit();
    }
}
