<?php

/**
 * Configuración de correo electrónico
 * Archivo: config/mail.php
 */

// Configuración SMTP
define('SMTP_HOST', 'smtp.gmail.com'); // Cambiar según tu proveedor
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_correo@gmail.com');
define('SMTP_PASS', 'tu_contraseña_o_app_password');
define('SMTP_FROM', 'notificaciones@punto_venta.com');
define('SMTP_FROM_NAME', 'Sistema Punto de Venta');

// Configuración de notificaciones
define('NOTIFY_LOW_STOCK', true);
define('LOW_STOCK_THRESHOLD', 5);
define('NOTIFY_DAILY_REPORT', true);
define('DAILY_REPORT_TIME', '20:00'); // 8:00 PM
define('NOTIFY_SALES_AMOUNT', 10000); // Notificar ventas mayores a RD$10,000

// Emails de administradores
define('ADMIN_EMAILS', [
    'admin1@punto_venta.com',
    'admin2@punto_venta.com'
]);

// Usar PHPMailer
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);

        // Configuración del servidor
        $this->mail->isSMTP();
        $this->mail->Host = SMTP_HOST;
        $this->mail->SMTPAuth = true;
        $this->mail->Username = SMTP_USER;
        $this->mail->Password = SMTP_PASS;
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = SMTP_PORT;

        // Remitente
        $this->mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);

        // Configuración adicional
        $this->mail->isHTML(true);
        $this->mail->CharSet = 'UTF-8';
    }

    /**
     * Enviar correo
     */
    public function send($to, $subject, $body, $attachments = [])
    {
        try {
            // Limpiar destinatarios anteriores
            $this->mail->clearAddresses();

            // Destinatario
            if (is_array($to)) {
                foreach ($to as $email) {
                    $this->mail->addAddress($email);
                }
            } else {
                $this->mail->addAddress($to);
            }

            // Asunto y cuerpo
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            $this->mail->AltBody = strip_tags($body);

            // Adjuntos
            foreach ($attachments as $attachment) {
                if (file_exists($attachment)) {
                    $this->mail->addAttachment($attachment);
                }
            }

            $this->mail->send();

            // Registrar envío
            $this->logEmail($to, $subject, 'success');

            return ['success' => true, 'message' => 'Correo enviado exitosamente'];
        } catch (Exception $e) {
            // Registrar error
            $this->logEmail($to, $subject, 'error', $e->getMessage());

            return [
                'success' => false,
                'message' => 'Error al enviar correo: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Registrar envío de email
     */
    private function logEmail($to, $subject, $status, $error = null)
    {
        $logFile = __DIR__ . '/../logs/email_log.txt';
        $log = date('Y-m-d H:i:s') . " | {$status} | " .
            (is_array($to) ? implode(',', $to) : $to) .
            " | {$subject}" . ($error ? " | {$error}" : "") . "\n";
        file_put_contents($logFile, $log, FILE_APPEND);
    }

    /**
     * Enviar notificación de stock bajo
     */
    public function sendLowStockAlert($products)
    {
        if (empty($products)) return null;

        $subject = "⚠️ ALERTA: Productos con Stock Bajo - " . date('d/m/Y');

        ob_start();
        include __DIR__ . '/../templates/emails/low_stock.php';
        $body = ob_get_clean();

        return $this->send(ADMIN_EMAILS, $subject, $body);
    }

    /**
     * Enviar reporte diario
     */
    public function sendDailyReport($data)
    {
        $subject = "📊 Reporte Diario - Punto de Venta - " . date('d/m/Y');

        ob_start();
        include __DIR__ . '/../templates/emails/daily_report.php';
        $body = ob_get_clean();

        return $this->send(ADMIN_EMAILS, $subject, $body);
    }

    /**
     * Enviar notificación de cierre de caja
     */
    public function sendCashClosedNotification($cashData)
    {
        $subject = "💰 Cierre de Caja - " . date('d/m/Y H:i');

        ob_start();
        include __DIR__ . '/../templates/emails/cash_closed.php';
        $body = ob_get_clean();

        return $this->send(ADMIN_EMAILS, $subject, $body);
    }

    /**
     * Enviar notificación de backup
     */
    public function sendBackupNotification($result)
    {
        $subject = "💾 Backup " . ($result['success'] ? "Completado" : "Fallido") .
            " - " . date('d/m/Y H:i');

        ob_start();
        include __DIR__ . '/../templates/emails/backup_completed.php';
        $body = ob_get_clean();

        return $this->send(ADMIN_EMAILS, $subject, $body);
    }

    /**
     * Enviar confirmación de venta
     */
    public function sendSaleConfirmation($sale, $clientEmail = null)
    {
        if (!$clientEmail) return null;

        $subject = "✅ Confirmación de Compra - Factura #{$sale['invoice_number']}";

        ob_start();
        include __DIR__ . '/../templates/emails/sale_confirmation.php';
        $body = ob_get_clean();

        return $this->send($clientEmail, $subject, $body);
    }

    /**
     * Enviar notificación de venta importante
     */
    public function sendImportantSaleAlert($sale)
    {
        if ($sale['total'] < NOTIFY_SALES_AMOUNT) return null;

        $subject = "🎉 VENTA IMPORTANTE - RD$ " . number_format($sale['total'], 2);

        ob_start();
        include __DIR__ . '/../templates/emails/important_sale.php';
        $body = ob_get_clean();

        return $this->send(ADMIN_EMAILS, $subject, $body);
    }
}
