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
                $cashier['cash_sales'] -
                $cashier['expenses'];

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
    public function getHistory($page = 1, $limit = 20)
    {
        $offset = ($page - 1) * $limit;
        $history = $this->cashRegister->getHistory($limit, $offset);
        $total = $this->cashRegister->getTotalCount();

        return [
            'history' => $history,
            'total' => $total,
            'pages' => ceil($total / $limit),
            'current_page' => $page
        ];
    }

    /**
     * Actualizar ventas en caja
     */
    public function updateSales($saleId, $paymentMethod, $amount)
    {
        return $this->cashRegister->updateSales($saleId, $paymentMethod, $amount);
    }
}
