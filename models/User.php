<?php

/**
 * Modelo de Usuario
 * Archivo: models/User.php
 */

require_once __DIR__ . '/../config/database.php';

class User
{
    private $conn;
    private $table = 'users';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Iniciar sesión
     */
    public function login($username, $password)
    {
        try {
            $query = "SELECT id, username, password, email, full_name, role, is_active 
                      FROM " . $this->table . " 
                      WHERE (username = :username_param OR email = :email_param) AND is_active = 1";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username_param', $username);
            $stmt->bindParam(':email_param', $username);
            $stmt->execute();

            // En SQL Server, usar fetch en lugar de rowCount()
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                // Verificar contraseña
                if (password_verify($password, $row['password'])) {
                    // Actualizar último login
                    $this->updateLastLogin($row['id']);

                    return [
                        'id' => $row['id'],
                        'username' => $row['username'],
                        'email' => $row['email'],
                        'full_name' => $row['full_name'],
                        'role' => $row['role']
                    ];
                } else {
                    error_log("Contraseña incorrecta para usuario: $username");
                }
            } else {
                error_log("Usuario no encontrado: $username");
            }

            return false;
        } catch (PDOException $e) {
            error_log("Error en login: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar fecha de último login
     */
    private function updateLastLogin($user_id)
    {
        try {
            $query = "UPDATE " . $this->table . " 
                      SET last_login = GETDATE() 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar último login: " . $e->getMessage());
        }
    }

    /**
     * Obtener usuario por ID
     */
    public function getUserById($id)
    {
        try {
            $query = "SELECT id, username, email, full_name, role, is_active, created_at, last_login 
                      FROM " . $this->table . " 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Registrar un nuevo usuario
     */
    public function register()
    {
        try {
            // Verificar si el usuario ya existe
            if ($this->usernameExists()) {
                return false;
            }

            // Encriptar contraseña
            $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);

            $query = "INSERT INTO " . $this->table . " 
                      (username, password, email, full_name, role) 
                      VALUES 
                      (:username, :password, :email, :full_name, :role)";

            $stmt = $this->conn->prepare($query);

            // Limpiar datos
            $this->username = htmlspecialchars(strip_tags($this->username));
            $this->email = htmlspecialchars(strip_tags($this->email));
            $this->full_name = htmlspecialchars(strip_tags($this->full_name));

            $stmt->bindParam(':username', $this->username);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':full_name', $this->full_name);
            $stmt->bindParam(':role', $this->role);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en registro: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verificar si el username ya existe
     */
    public function usernameExists()
    {
        try {
            $query = "SELECT id FROM " . $this->table . " 
                      WHERE username = :username_param OR email = :email_param";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username_param', $this->username);
            $stmt->bindParam(':email_param', $this->email);
            $stmt->execute();

            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            error_log("Error al verificar existencia: " . $e->getMessage());
            return true;
        }
    }

    /**
     * Validar datos de registro
     */
    /**
     * Validar datos de registro
     */
    public function validateRegistration($data)
    {
        $errors = [];

        // Validar username
        if (empty($data['username'])) {
            $errors[] = "El nombre de usuario es requerido";
        } elseif (strlen($data['username']) < 3) {
            $errors[] = "El nombre de usuario debe tener al menos 3 caracteres";
        } elseif (strlen($data['username']) > 50) {
            $errors[] = "El nombre de usuario no puede exceder 50 caracteres";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            $errors[] = "El nombre de usuario solo puede contener letras, números y guión bajo";
        }

        // Validar email
        if (empty($data['email'])) {
            $errors[] = "El email es requerido";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El email no es válido";
        }

        // Validar nombre completo
        if (empty($data['full_name'])) {
            $errors[] = "El nombre completo es requerido";
        } elseif (strlen($data['full_name']) < 5) {
            $errors[] = "El nombre completo debe tener al menos 5 caracteres";
        }

        // Validar contraseña
        if (empty($data['password'])) {
            $errors[] = "La contraseña es requerida";
        } elseif (strlen($data['password']) < 6) {
            $errors[] = "La contraseña debe tener al menos 6 caracteres";
        }

        // Validar confirmación de contraseña
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = "Las contraseñas no coinciden";
        }

        // Validar rol
        if (!in_array($data['role'], ['admin', 'user'])) {
            $errors[] = "Rol no válido";
        }

        return $errors;
    }
}
