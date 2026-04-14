<?php

/**
 * Configuración de la conexión a SQL Server
 * Archivo: config/database.php
 */

class Database
{
    private $host = "DESKTOP-8589EN5"; // Cambiar según tu configuración
    private $port = "1433"; // Puerto por defecto de SQL Server
    private $db_name = "ferreteria_db"; // Nombre de tu base de datos
    private $username = "joan_inf"; // Usuario de SQL Server
    private $password = "joan1234"; // Contraseña de SQL Server
    private $conn;

    /**
     * Establece la conexión con SQL Server
     * @return PDO|null Objeto PDO con la conexión o null si falla
     */
    public function getConnection()
    {
        $this->conn = null;

        try {
            // Cadena de conexión para SQL Server
            $connectionString = "sqlsrv:Server=" . $this->host . "," . $this->port . ";Database=" . $this->db_name;

            // Opciones de PDO para SQL Server
            $options = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
            );

            // Crear la conexión
            $this->conn = new PDO($connectionString, $this->username, $this->password, $options);

            //echo "Conexión exitosa a la base de datos"; // Para probar

        } catch (PDOException $exception) {
            // Registrar error en archivo de log
            error_log("Error de conexión: " . $exception->getMessage());
            die("Error de conexión a la base de datos: " . $exception->getMessage());
        }

        return $this->conn;
    }

    /**
     * Ejecuta una consulta con prepared statements
     * @param string $sql Consulta SQL
     * @param array $params Parámetros para la consulta
     * @return PDOStatement Resultado de la consulta
     */
    public function executeQuery($sql, $params = [])
    {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Error en consulta: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Inicia una transacción
     */
    public function beginTransaction()
    {
        return $this->conn->beginTransaction();
    }

    /**
     * Confirma una transacción
     */
    public function commit()
    {
        return $this->conn->commit();
    }

    /**
     * Revierte una transacción
     */
    public function rollback()
    {
        return $this->conn->rollBack();
    }

    /**
     * Obtiene el último ID insertado
     * @return string Último ID insertado
     */
    public function getLastInsertId()
    {
        return $this->conn->lastInsertId();
    }
}