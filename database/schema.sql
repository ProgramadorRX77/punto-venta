-- ============================================
-- SCRIPT COMPLETO DE BASE DE DATOS - FERRETERÍA
-- ============================================

-- Crear la base de datos
CREATE DATABASE ferreteria_db;
GO

USE ferreteria_db;
GO

-- ============================================
-- 1. TABLA DE USUARIOS
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY IDENTITY(1,1),
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) CHECK (role IN ('admin', 'user')) NOT NULL,
    is_active BIT DEFAULT 1,
    created_at DATETIME DEFAULT GETDATE(),
    last_login DATETIME
);
GO

-- ============================================
-- 2. TABLA DE CLIENTES
-- ============================================
CREATE TABLE clients (
    id INT PRIMARY KEY IDENTITY(1,1),
    rnc VARCHAR(11) NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    created_at DATETIME DEFAULT GETDATE()
);
GO

-- ============================================
-- 3. TABLA DE PROVEEDORES
-- ============================================
CREATE TABLE providers (
    id INT PRIMARY KEY IDENTITY(1,1),
    rnc VARCHAR(11) UNIQUE NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    contact_name VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    address TEXT NULL,
    is_active BIT DEFAULT 1,
    created_at DATETIME DEFAULT GETDATE()
);
GO

-- ============================================
-- 4. TABLA DE CATEGORÍAS
-- ============================================
CREATE TABLE categories (
    id INT PRIMARY KEY IDENTITY(1,1),
    name VARCHAR(50) NOT NULL,
    description TEXT NULL,
    created_at DATETIME DEFAULT GETDATE()
);
GO

-- ============================================
-- 5. TABLA DE PRODUCTOS
-- ============================================
CREATE TABLE products (
    id INT PRIMARY KEY IDENTITY(1,1),
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    min_stock INT DEFAULT 5,
    provider_id INT NULL,
    category_id INT NULL,
    image_url VARCHAR(255) NULL,
    is_active BIT DEFAULT 1,
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (provider_id) REFERENCES providers(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
GO

-- ============================================
-- 6. TABLA DE VENTAS
-- ============================================
CREATE TABLE sales (
    id INT PRIMARY KEY IDENTITY(1,1),
    invoice_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    client_id INT NULL,
    total DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) DEFAULT 0,
    payment_method VARCHAR(20) DEFAULT 'cash',
    created_at DATETIME DEFAULT GETDATE(),
    is_void BIT DEFAULT 0,
    void_reason TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (client_id) REFERENCES clients(id)
);
GO

-- ============================================
-- 7. TABLA DE DETALLES DE VENTA
-- ============================================
CREATE TABLE sale_details (
    id INT PRIMARY KEY IDENTITY(1,1),
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
GO

-- ============================================
-- 8. TABLA DE CAJA REGISTRADORA
-- ============================================
CREATE TABLE cash_register (
    id INT PRIMARY KEY IDENTITY(1,1),
    user_id INT NOT NULL,
    opening_amount DECIMAL(10,2) NOT NULL,
    opening_date DATETIME DEFAULT GETDATE(),
    closing_amount DECIMAL(10,2) NULL,
    closing_date DATETIME NULL,
    expected_amount DECIMAL(10,2) NULL,
    cash_sales DECIMAL(10,2) DEFAULT 0,
    card_sales DECIMAL(10,2) DEFAULT 0,
    transfer_sales DECIMAL(10,2) DEFAULT 0,
    expenses DECIMAL(10,2) DEFAULT 0,
    notes TEXT NULL,
    status VARCHAR(20) DEFAULT 'open',
    closed_by INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (closed_by) REFERENCES users(id)
);
GO

-- ============================================
-- 9. TABLA DE MOVIMIENTOS DE INVENTARIO
-- ============================================
CREATE TABLE inventory_movements (
    id INT PRIMARY KEY IDENTITY(1,1),
    product_id INT NOT NULL,
    type VARCHAR(20) CHECK (type IN ('entry', 'exit', 'adjustment')) NOT NULL,
    quantity INT NOT NULL,
    reason TEXT NULL,
    user_id INT NOT NULL,
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
GO

-- ============================================
-- 10. TABLA DE NOTIFICACIONES
-- ============================================
CREATE TABLE notifications (
    id INT PRIMARY KEY IDENTITY(1,1),
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    data TEXT NULL,
    is_read BIT DEFAULT 0,
    user_id INT NULL,
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
GO

-- ============================================
-- ÍNDICES PARA MEJORAR RENDIMIENTO
-- ============================================
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_products_code ON products(code);
CREATE INDEX idx_products_name ON products(name);
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_stock ON products(stock);
CREATE INDEX idx_sales_date ON sales(created_at);
CREATE INDEX idx_sales_user ON sales(user_id);
CREATE INDEX idx_sales_client ON sales(client_id);
CREATE INDEX idx_clients_rnc ON clients(rnc);
CREATE INDEX idx_clients_name ON clients(name);
CREATE INDEX idx_providers_rnc ON providers(rnc);
CREATE INDEX idx_providers_company ON providers(company_name);
CREATE INDEX idx_inventory_movements_date ON inventory_movements(created_at);
CREATE INDEX idx_inventory_movements_product ON inventory_movements(product_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_read ON notifications(is_read);
CREATE INDEX idx_notifications_date ON notifications(created_at);
GO

-- ============================================
-- INSERTAR CATEGORÍAS POR DEFECTO
-- ============================================
INSERT INTO categories (name, description) VALUES 
('Herramientas', 'Herramientas manuales y eléctricas'),
('Materiales', 'Materiales de construcción'),
('Pinturas', 'Pinturas y accesorios'),
('Ferretería', 'Artículos de ferretería en general'),
('Jardinería', 'Artículos de jardinería'),
('Electricidad', 'Materiales eléctricos'),
('Plomería', 'Artículos de plomería'),
('Seguridad', 'Equipos de seguridad industrial');
GO

-- ============================================
-- INSERTAR USUARIO ADMINISTRADOR POR DEFECTO
-- Contraseña: admin123
-- ============================================
INSERT INTO users (username, password, email, full_name, role, is_active) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@ferreteria.com', 'Administrador del Sistema', 'admin', 1);
GO

-- ============================================
-- INSERTAR CLIENTES DE PRUEBA
-- ============================================
INSERT INTO clients (name, rnc, phone, email, address) VALUES 
('Juan Pérez', '10101010101', '809-555-0101', 'juan.perez@email.com', 'Calle Principal #123, Santo Domingo'),
('María Gómez', '20202020202', '809-555-0202', 'maria.gomez@email.com', 'Avenida Central #456, Santiago'),
('Carlos Rodríguez', '30303030303', '809-555-0303', 'carlos.rodriguez@email.com', 'Calle Secundaria #789, La Romana'),
('Ana Martínez', '40404040404', '809-555-0404', 'ana.martinez@email.com', 'Urbanización Los Jardines #12, Puerto Plata'),
('Luis Fernández', '50505050505', '809-555-0505', 'luis.fernandez@email.com', 'Residencial El Parque #34, San Francisco de Macorís');
GO

-- ============================================
-- INSERTAR PROVEEDORES DE PRUEBA
-- ============================================
INSERT INTO providers (rnc, company_name, contact_name, phone, email, address, is_active) VALUES 
('10123456789', 'Ferretería Industrial SRL', 'Pedro Marte', '809-555-1001', 'ventas@ferreteriaindustrial.com', 'Av. Industrial #45, Santo Domingo', 1),
('10234567890', 'Materiales del Caribe', 'Luisa Reyes', '809-555-1002', 'ventas@materialescaribe.com', 'Calle Comercial #23, Santiago', 1),
('10345678901', 'Tools & More', 'Roberto Jiménez', '809-555-1003', 'info@toolsandmore.com', 'Zona Franca #67, La Romana', 1),
('10456789012', 'Distribuidora Eléctrica', 'Carmen Vega', '809-555-1004', 'ventas@distribuidoraelectrica.com', 'Av. Electricidad #89, Santo Domingo', 1);
GO

-- ============================================
-- INSERTAR PRODUCTOS DE PRUEBA
-- ============================================
INSERT INTO products (code, name, description, price, stock, min_stock, provider_id, category_id, is_active) VALUES 
('PROD001', 'Martillo de Carpintero', 'Martillo profesional de acero con mango de fibra de vidrio', 500.00, 25, 5, 1, 1, 1),
('PROD002', 'Destornillador Philips', 'Juego de destornilladores de precisión', 250.00, 30, 5, 2, 1, 1),
('PROD003', 'Taladro Eléctrico', 'Taladro de 500W con velocidad variable', 2500.00, 15, 5, 3, 1, 1),
('PROD004', 'Cinta Métrica', 'Cinta métrica de 5 metros con bloqueo', 150.00, 50, 10, 1, 1, 1),
('PROD005', 'Llave Inglesa', 'Llave ajustable de 12 pulgadas', 450.00, 20, 5, 2, 1, 1),
('PROD006', 'Pintura Blanca', 'Galón de pintura látex blanca', 800.00, 40, 10, 3, 3, 1),
('PROD007', 'Cemento Gris', 'Bolsa de cemento gris de 42.5 kg', 350.00, 100, 20, 2, 2, 1),
('PROD008', 'Tubo PVC', 'Tubo PVC de 1/2 pulgada x 3 metros', 120.00, 200, 30, 4, 7, 1),
('PROD009', 'Cerradura', 'Cerradura para puerta de seguridad', 850.00, 25, 5, 1, 4, 1),
('PROD010', 'Extensiones Eléctricas', 'Extensiones eléctricas de 15 metros', 350.00, 35, 10, 4, 6, 1);
GO

-- ============================================
-- INSERTAR VENTAS DE PRUEBA (ÚLTIMOS 30 DÍAS)
-- ============================================
-- Venta 1
INSERT INTO sales (invoice_number, user_id, client_id, total, subtotal, tax, payment_method, created_at, is_void) 
VALUES ('FAC-202503-000001', 1, 1, 590.00, 500.00, 90.00, 'cash', DATEADD(day, -25, GETDATE()), 0);

INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (1, 1, 1, 500.00, 500.00);

-- Venta 2
INSERT INTO sales (invoice_number, user_id, client_id, total, subtotal, tax, payment_method, created_at, is_void) 
VALUES ('FAC-202503-000002', 1, 2, 1180.00, 1000.00, 180.00, 'card', DATEADD(day, -20, GETDATE()), 0);

INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (2, 1, 2, 500.00, 1000.00);

-- Venta 3
INSERT INTO sales (invoice_number, user_id, client_id, total, subtotal, tax, payment_method, created_at, is_void) 
VALUES ('FAC-202503-000003', 1, 3, 2950.00, 2500.00, 450.00, 'transfer', DATEADD(day, -15, GETDATE()), 0);

INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (3, 3, 1, 2500.00, 2500.00);

-- Venta 4
INSERT INTO sales (invoice_number, user_id, client_id, total, subtotal, tax, payment_method, created_at, is_void) 
VALUES ('FAC-202504-000004', 1, NULL, 885.00, 750.00, 135.00, 'cash', DATEADD(day, -10, GETDATE()), 0);

INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (4, 5, 1, 450.00, 450.00);
INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (4, 6, 1, 300.00, 300.00);

-- Venta 5
INSERT INTO sales (invoice_number, user_id, client_id, total, subtotal, tax, payment_method, created_at, is_void) 
VALUES ('FAC-202504-000005', 1, 4, 1770.00, 1500.00, 270.00, 'card', DATEADD(day, -5, GETDATE()), 0);

INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (5, 2, 3, 250.00, 750.00);
INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (5, 4, 2, 150.00, 300.00);
INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) 
VALUES (5, 7, 1, 350.00, 350.00);

-- Venta 6 (venta anulada)
INSERT INTO sales (invoice_number, user_id, client_id, total, subtotal, tax, payment_method, created_at, is_void, void_reason) 
VALUES ('FAC-202504-000006', 1, 5, 850.00, 720.34, 129.66, 'cash', DATEADD(day, -3, GETDATE()), 1, 'Error en el producto');
GO

-- ============================================
-- ACTUALIZAR STOCK DE PRODUCTOS SEGÚN VENTAS
-- ============================================
UPDATE products SET stock = 22 WHERE id = 1;  -- Martillo
UPDATE products SET stock = 27 WHERE id = 2;  -- Destornillador
UPDATE products SET stock = 14 WHERE id = 3;  -- Taladro
UPDATE products SET stock = 48 WHERE id = 4;  -- Cinta métrica
UPDATE products SET stock = 19 WHERE id = 5;  -- Llave inglesa
UPDATE products SET stock = 39 WHERE id = 6;  -- Pintura
UPDATE products SET stock = 99 WHERE id = 7;  -- Cemento
GO

-- ============================================
-- VERIFICAR DATOS INSERTADOS
-- ============================================
SELECT 'Usuarios' as Tabla, COUNT(*) as Cantidad FROM users
UNION ALL
SELECT 'Clientes', COUNT(*) FROM clients
UNION ALL
SELECT 'Proveedores', COUNT(*) FROM providers
UNION ALL
SELECT 'Categorías', COUNT(*) FROM categories
UNION ALL
SELECT 'Productos', COUNT(*) FROM products
UNION ALL
SELECT 'Ventas', COUNT(*) FROM sales
UNION ALL
SELECT 'Detalles de Venta', COUNT(*) FROM sale_details;
GO

-- ============================================
-- MOSTRAR RESULTADOS
-- ============================================
PRINT '==========================================';
PRINT 'BASE DE DATOS CREADA EXITOSAMENTE';
PRINT '==========================================';
PRINT 'Usuario administrador: admin';
PRINT 'Contraseña: admin123';
PRINT '==========================================';
GO