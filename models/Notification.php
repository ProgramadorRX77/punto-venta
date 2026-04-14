<?php

/**
 * Modelo de Notificaciones
 * Archivo: models/Notification.php
 */

require_once __DIR__ . '/../config/database.php';

class Notification
{
    private $conn;
    private $table = 'notifications';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->createTable();
    }

    /**
     * Crear tabla de notificaciones
     */
    private function createTable()
    {
        $query = "IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='notifications' AND xtype='U')
                  CREATE TABLE notifications (
                      id INT PRIMARY KEY IDENTITY(1,1),
                      type VARCHAR(50) NOT NULL,
                      title VARCHAR(255) NOT NULL,
                      message TEXT NOT NULL,
                      data TEXT,
                      is_read BIT DEFAULT 0,
                      user_id INT,
                      created_at DATETIME DEFAULT GETDATE(),
                      FOREIGN KEY (user_id) REFERENCES users(id)
                  )";

        $this->conn->exec($query);
    }

    /**
     * Crear notificación
     */
    public function create($type, $title, $message, $data = null, $userId = null)
    {
        $query = "INSERT INTO " . $this->table . " 
                  (type, title, message, data, user_id) 
                  VALUES 
                  (:type, :title, :message, :data, :user_id)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':message', $message);

        $jsonData = $data ? json_encode($data) : null;
        $stmt->bindParam(':data', $jsonData);
        $stmt->bindParam(':user_id', $userId);

        return $stmt->execute();
    }

    /**
     * Obtener notificaciones no leídas
     */
    public function getUnread($userId = null)
    {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE is_read = 0";

        if ($userId) {
            $query .= " AND (user_id = :user_id OR user_id IS NULL)";
        }

        $query .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);

        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Marcar como leída
     */
    public function markAsRead($id)
    {
        $query = "UPDATE " . $this->table . " 
                  SET is_read = 1 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Marcar todas como leídas
     */
    public function markAllAsRead($userId = null)
    {
        $query = "UPDATE " . $this->table . " 
                  SET is_read = 1 
                  WHERE is_read = 0";

        if ($userId) {
            $query .= " AND (user_id = :user_id OR user_id IS NULL)";
        }

        $stmt = $this->conn->prepare($query);

        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        return $stmt->execute();
    }

    /**
     * Obtener todas las notificaciones
     */
    public function getAll($limit = 50, $offset = 0)
    {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY created_at DESC 
                  OFFSET :offset ROWS FETCH NEXT :limit ROWS ONLY";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Eliminar notificaciones antiguas
     */
    public function deleteOld($days = 30)
    {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE created_at < DATEADD(day, -:days, GETDATE())";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':days', $days, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
