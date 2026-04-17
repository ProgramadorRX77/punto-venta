<?php
require_once __DIR__ . '/../../../controllers/AuthController.php';
require_once __DIR__ . '/../../../controllers/CashController.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/session.php';
require_once __DIR__ . '/../../../config/constants.php';

// Verificar sesión
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    header('Location: /practicas/punto-venta/views/login/index.php');
    exit();
}

$page_title = 'Punto de Venta';
$isAdmin = SessionManager::isAdmin();

// Verificar si hay caja abierta
$cashController = new CashController();
$cashStatus = $cashController->getCashierStatus();

// Si es vendedor y no hay caja abierta
$noCashOpen = (!$isAdmin && !$cashStatus['is_open']);

// Cargar productos
$db = new Database();
$conn = $db->getConnection();
$products = [];

try {
    $query = "SELECT id, code, name, price, stock, image_url 
              FROM products 
              WHERE is_active = 1 AND stock > 0 
              ORDER BY name ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error cargando productos: " . $e->getMessage());
}

include_once __DIR__ . '/../../../includes/header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta - <?php echo APP_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* ========== RESET Y BASE ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
        }

        /* ========== MODAL APERTURA DE CAJA ========== */
        .cash-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .cash-modal {
            background: white;
            border-radius: 24px;
            width: 450px;
            max-width: 90%;
            overflow: hidden;
            animation: slideIn 0.3s ease;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .cash-modal-header {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .cash-modal-header i {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .cash-modal-header h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .cash-modal-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .cash-modal-body {
            padding: 30px;
        }

        .cash-modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 15px;
        }

        .btn-cancel {
            flex: 1;
            background: #ef4444;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-open-cash {
            flex: 2;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
        }

        /* ========== HEADER ========== */
        .pos-header {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        /* ========== MAIN LAYOUT ========== */
        .pos-main {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
            padding: 20px;
            height: calc(100vh - 70px);
        }

        .pos-products {
            background: white;
            border-radius: 16px;
            padding: 20px;
            overflow-y: auto;
        }

        /* Contenedor principal del carrito */
        .pos-cart {
            background: white;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        /* ========== BÚSQUEDA ========== */
        .search-section {
            margin-bottom: 20px;
        }

        .search-box,
        .barcode-input {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .search-box input,
        .barcode-input input {
            flex: 1;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
        }

        .search-box button,
        .barcode-input button {
            padding: 12px 24px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        /* ========== GRID DE PRODUCTOS ========== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .product-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        .product-image {
            height: 100px;
            background: #f1f5f9;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
        }

        .product-code {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .product-price {
            color: #10b981;
            font-weight: bold;
            font-size: 16px;
        }

        .product-stock {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }

        /* ========== CARRITO ========== */
        .cart-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .btn-clear {
            background: #64748b;
            color: white;
            padding: 5px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        /* ========== SECCIÓN CLIENTE ========== */
        .client-section {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .client-info {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .client-info input {
            flex: 1;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            min-width: 150px;
        }

        .btn-small {
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background: #3b82f6;
            color: white;
            font-size: 12px;
        }

        /* ========== TABLA DEL CARRITO ========== */
        /* Área de items del carrito - limitar altura y hacer scroll */
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            max-height: 280px;
            /* Altura fija para que los items hagan scroll */
            min-height: 150px;
        }

        #cartTable {
            width: 100%;
            border-collapse: collapse;
        }

        #cartTable th,
        #cartTable td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .remove-item {
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 8px;
            cursor: pointer;
        }

        .quantity-input {
            width: 60px;
            padding: 5px;
        }

        /* ========== TOTALES ========== */
        /* Totales - siempre visibles */
        .cart-totals {
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }

        .grand-total {
            font-size: 18px;
            font-weight: bold;
            color: #10b981;
            border-top: 1px solid #e2e8f0;
            margin-top: 10px;
            padding-top: 10px;
        }

        /* ========== BOTONES DE ACCIÓN (SIEMPRE VISIBLES) ========== */
        .cart-actions {
            padding: 15px 20px;
            display: flex;
            gap: 10px;
            background: white;
            border-top: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .btn-process {
            flex: 2;
            background: #10b981;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-process:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-void-item {
            flex: 1;
            background: #ef4444;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-void-item:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* ========== MODALES GENERALES ========== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(3px);
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 500px;
            max-width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: modalFadeIn 0.2s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            border-radius: 20px 20px 0 0;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .modal-header .close {
            font-size: 28px;
            cursor: pointer;
            color: #94a3b8;
            transition: color 0.2s;
            line-height: 1;
        }

        .modal-header .close:hover {
            color: #ef4444;
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            padding: 15px 25px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: #f8fafc;
            border-radius: 0 0 20px 20px;
        }

        .modal-footer button {
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .modal-footer .btn-cancel {
            background: #f1f5f9;
            color: #1e293b;
            border: none;
        }

        .modal-footer .btn-cancel:hover {
            background: #e2e8f0;
        }

        .modal-footer .btn-save {
            background: #10b981;
            color: white;
            border: none;
        }

        .modal-footer .btn-save:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e293b;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f59e0b;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #64748b;
        }

        /* ========== TICKET ========== */
        .ticket {
            font-family: monospace;
            font-size: 12px;
            line-height: 1.4;
        }

        .ticket-header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ddd;
        }

        .ticket-items {
            margin: 15px 0;
        }

        .ticket-item {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .ticket-total {
            border-top: 1px dashed #ddd;
            margin-top: 10px;
            padding-top: 10px;
        }

        .ticket-footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #ddd;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .pos-main {
                grid-template-columns: 1fr;
                height: auto;
            }
        }

        /* Altura dinámica usando viewport */
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            max-height: calc(100vh - 420px);
            /* Ajusta según los elementos superiores */
            min-height: 120px;
        }

        /* Para pantallas pequeñas */
        @media (max-width: 768px) {
            .cart-items {
                max-height: calc(100vh - 480px);
            }
        }

        /* Para pantallas grandes */
        @media (min-width: 1200px) {
            .cart-items {
                max-height: calc(100vh - 400px);
            }
        }
    </style>
</head>

<body>

    <!-- Modal de apertura de caja (solo para vendedores sin caja abierta) -->
    <?php if ($noCashOpen): ?>
        <div class="cash-overlay" id="cashOverlay">
            <div class="cash-modal">
                <div class="cash-modal-header">
                    <i class="fas fa-cash-register"></i>
                    <h2>Abrir Caja</h2>
                    <p>Debe abrir la caja antes de comenzar a vender</p>
                </div>
                <div class="cash-modal-body">
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Monto Inicial (RD$)</label>
                        <input type="number" id="openingAmount" step="0.01" placeholder="0.00" autofocus>
                        <small>Dinero en efectivo con el que inicia la caja</small>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-sticky-note"></i> Notas (opcional)</label>
                        <textarea id="openingNotes" rows="2" placeholder="Observaciones al abrir la caja"></textarea>
                    </div>
                </div>
                <div class="cash-modal-footer">
                    <button class="btn-cancel" onclick="logout()">Cerrar Sesión</button>
                    <button class="btn-open-cash" onclick="openCashier()">Abrir Caja</button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="pos-container" <?php echo $noCashOpen ? 'style="opacity:0.5; pointer-events:none;"' : ''; ?>>
        <!-- HEADER -->
        <div class="pos-header">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['username'] ?? 'Usuario'; ?></span>
            </div>
            <div class="date-time">
                <i class="fas fa-calendar-alt"></i>
                <span id="currentDate"></span>
                <i class="fas fa-clock"></i>
                <span id="currentTime"></span>
            </div>
            <div>
                <?php if (!$isAdmin && $cashStatus['is_open']): ?>
                    <button onclick="showCloseCashModal()" class="logout-btn"
                        style="background: #f59e0b; margin-right: 10px;">
                        <i class="fas fa-cash-register"></i> Cerrar Caja
                    </button>
                <?php endif; ?>
                <a href="/practicas/punto-venta/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="pos-main">
            <!-- Panel izquierdo: Productos -->
            <div class="pos-products">
                <div class="search-section">
                    <div class="search-box">
                        <input type="text" id="productSearch" placeholder="Buscar por código o nombre...">
                        <button id="searchBtn"><i class="fas fa-search"></i> Buscar</button>
                    </div>
                    <div class="barcode-input">
                        <input type="text" id="barcode" placeholder="Escanea código de barras">
                        <button id="addByBarcode"><i class="fas fa-plus"></i> Agregar</button>
                    </div>
                </div>
                <div class="products-grid" id="productsGrid">
                    <?php foreach ($products as $product): ?>
                        <?php
                        $imageUrl = '/practicas/punto-venta/assets/img/no-image.png';
                        if (!empty($product['image_url'])) {
                            $imageUrl = (strpos($product['image_url'], '/') === 0) ? $product['image_url'] : '/practicas/punto-venta/uploads/products/' . $product['image_url'];
                        }
                        ?>
                        <div class="product-card"
                            onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)">
                            <div class="product-image">
                                <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                    onerror="this.src='/practicas/punto-venta/assets/img/no-image.png'">
                            </div>
                            <div class="product-code"><?php echo $product['code']; ?></div>
                            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-price">RD$ <?php echo number_format($product['price'], 2); ?></div>
                            <div class="product-stock">Stock: <?php echo $product['stock']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Panel derecho: Carrito -->
            <div class="pos-cart">
                <div class="cart-header">
                    <h3>Carrito de Compras</h3>
                    <button id="clearCart" class="btn-clear"><i class="fas fa-trash-alt"></i> Limpiar</button>
                </div>

                <div class="client-section">
                    <div class="client-info">
                        <i class="fas fa-user"></i>
                        <span>Cliente:</span>
                        <input type="text" id="clientSearch" placeholder="Buscar por RNC o nombre">
                        <button id="searchClientBtn" class="btn-small"><i class="fas fa-search"></i></button>
                        <button id="newClientBtn" class="btn-small" style="background:#10b981;"><i
                                class="fas fa-plus"></i> Nuevo</button>
                    </div>
                    <div id="clientDetails" style="display: none; margin-top: 10px;">
                        <div
                            style="background:#e8f5e9; padding:10px; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                            <div><strong id="clientName"></strong><br><small id="clientRnc"></small></div>
                            <button id="removeClientBtn"
                                style="background:#ef4444; color:white; border:none; border-radius:5px; padding:5px 10px; cursor:pointer;">✕</button>
                        </div>
                    </div>
                    <input type="hidden" id="clientId">
                </div>

                <div class="cart-items">
                    <table id="cartTable">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cant.</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <tr>
                                <td colspan="5">No hay productos en el carrito</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="cart-totals">
                    <div class="total-row"><span>Subtotal:</span><span id="subtotal">RD$ 0.00</span></div>
                    <div class="total-row"><span>ITBIS (18%):</span><span id="tax">RD$ 0.00</span></div>
                    <div class="total-row grand-total"><span>Total:</span><span id="total">RD$ 0.00</span></div>
                </div>

                <!-- Botones siempre visibles -->
                <div class="cart-actions">
                    <button id="processSale" class="btn-process"><i class="fas fa-check-circle"></i> Procesar
                        Venta</button>
                    <button id="voidLastItem" class="btn-void-item"><i class="fas fa-undo-alt"></i> Anular
                        Último</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Nuevo Cliente -->
    <div id="clientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nuevo Cliente</h3><span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group"><label>RNC:</label><input type="text" id="modalRnc" maxlength="11"></div>
                <div class="form-group"><label>Nombre *:</label><input type="text" id="modalName" required></div>
                <div class="form-group"><label>Email:</label><input type="email" id="modalEmail"></div>
                <div class="form-group"><label>Teléfono:</label><input type="text" id="modalPhone"></div>
                <div class="form-group"><label>Dirección:</label><textarea id="modalAddress" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn-cancel">Cancelar</button><button class="btn-save"
                    onclick="saveClient()">Guardar</button></div>
        </div>
    </div>

    <!-- Modal: Confirmar Venta -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirmar Venta</h3><span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de procesar esta venta?</p>
                <p><strong>Total:</strong> <span id="confirmTotal"></span></p>
                <p><strong>Productos:</strong> <span id="confirmItems"></span></p>
            </div>
            <div class="modal-footer"><button class="btn-cancel">Cancelar</button><button class="btn-save"
                    id="confirmSaleBtn">Confirmar</button></div>
        </div>
    </div>

    <!-- Modal: Factura / Ticket -->
    <div id="ticketModal" class="modal">
        <div class="modal-content" style="width: 400px;">
            <div class="modal-header">
                <h3>Factura de Venta</h3><span class="close">&times;</span>
            </div>
            <div class="modal-body" id="ticketBody"></div>
            <div class="modal-footer"><button class="btn-save" onclick="printTicket()">Imprimir</button><button
                    class="btn-cancel" onclick="closeTicket()">Cerrar</button></div>
        </div>
    </div>

    <!-- Modal: Cerrar Caja -->
    <div id="closeCashModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Cerrar Caja</h3><span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Monto en Efectivo (RD$):</label>
                    <input type="number" id="closingAmount" step="0.01" required>
                    <small>Dinero real que hay en la caja</small>
                </div>
                <div class="form-group">
                    <label>Notas (opcional):</label>
                    <textarea id="closingNotes" rows="2" placeholder="Observaciones al cerrar la caja"></textarea>
                </div>
                <div id="differenceMessage" class="info-box"></div>
            </div>
            <div class="modal-footer"><button class="btn-cancel">Cancelar</button><button class="btn-save"
                    onclick="confirmCloseCash()">Cerrar Caja</button></div>
        </div>
    </div>

    <script>
        // ========== VARIABLES GLOBALES ==========
        let cart = [];
        let currentClient = null;
        let cashierId = <?php echo $cashStatus['is_open'] ? $cashStatus['cashier']['id'] : 0; ?>;
        let expectedAmount = <?php echo $cashStatus['is_open'] ? $cashStatus['expected'] : 0; ?>;

        // ========== CAJA ==========
        function openCashier() {
            const amount = document.getElementById('openingAmount').value;
            const notes = document.getElementById('openingNotes').value;
            if (!amount || amount <= 0) {
                alert('Ingrese un monto inicial válido');
                return;
            }

            fetch('/practicas/punto-venta/api/cash_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'open',
                        amount: amount,
                        notes: notes
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('Caja abierta');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
        }

        function showCloseCashModal() {
            document.getElementById('closeCashModal').style.display = 'flex';
            document.getElementById('closingAmount').value = '';
            document.getElementById('differenceMessage').innerHTML = '';
        }

        function confirmCloseCash() {
            const amount = document.getElementById('closingAmount').value;
            const notes = document.getElementById('closingNotes').value;

            console.log('Cerrando caja - Monto:', amount);

            if (!amount || amount < 0) {
                alert('Por favor ingrese el monto en efectivo');
                return;
            }

            if (!confirm('¿Está seguro de cerrar la caja? Esta acción no se puede deshacer.')) {
                return;
            }

            // Cambiar texto del botón
            const closeBtn = document.querySelector('#closeCashModal .btn-save');
            const originalText = closeBtn.innerHTML;
            closeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cerrando...';
            closeBtn.disabled = true;

            fetch('/practicas/punto-venta/api/cash_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'close',
                        amount: parseFloat(amount),
                        notes: notes
                    })
                })
                .then(response => {
                    console.log('Respuesta HTTP:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Respuesta del servidor:', data);

                    if (data.success) {
                        alert(`Caja cerrada exitosamente\nDiferencia: RD$ ${parseFloat(data.difference).toFixed(2)}`);
                        // Cerrar el modal
                        document.getElementById('closeCashModal').style.display = 'none';
                        // Recargar la página para actualizar el estado
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Error desconocido'));
                        // Restaurar botón
                        closeBtn.innerHTML = originalText;
                        closeBtn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error detallado:', error);
                    alert('Error al cerrar la caja: ' + error.message);
                    // Restaurar botón
                    closeBtn.innerHTML = originalText;
                    closeBtn.disabled = false;
                });
        }

        document.getElementById('closingAmount')?.addEventListener('input', function() {
            const actual = parseFloat(this.value);
            if (!isNaN(actual)) {
                const diff = actual - expectedAmount;
                const msg = diff >= 0 ? `Sobrante: RD$ ${diff.toFixed(2)}` :
                    `Faltante: RD$ ${Math.abs(diff).toFixed(2)}`;
                document.getElementById('differenceMessage').innerHTML = `<strong>Diferencia:</strong> ${msg}`;
                document.getElementById('differenceMessage').style.color = diff >= 0 ? '#27ae60' : '#e74c3c';
            }
        });

        function logout() {
            window.location.href = '/practicas/punto-venta/logout.php';
        }

        // ========== PRODUCTOS ==========
        function loadProducts() {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '<div class="loading">Cargando productos...</div>';
            fetch('/practicas/punto-venta/api/pos_api.php?action=get_products')
                .then(r => r.json()).then(data => displayProducts(data))
                .catch(() => grid.innerHTML = '<div class="loading" style="color:red;">Error al cargar productos</div>');
        }

        function searchProducts() {
            const search = document.getElementById('productSearch').value.trim();
            if (!search) {
                loadProducts();
                return;
            }
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '<div class="loading">Buscando...</div>';
            fetch(`/practicas/punto-venta/api/pos_api.php?action=search_products&term=${encodeURIComponent(search)}`)
                .then(r => r.json()).then(data => displayProducts(data))
                .catch(() => grid.innerHTML = '<div class="loading" style="color:red;">Error en la búsqueda</div>');
        }

        function displayProducts(products) {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '';
            if (!products || products.length === 0) {
                grid.innerHTML = '<div class="loading">No hay productos disponibles</div>';
                return;
            }
            products.forEach(p => {
                const price = parseFloat(p.price) || 0,
                    stock = parseInt(p.stock) || 0;
                let imgUrl = p.image_url || '/practicas/punto-venta/assets/img/no-image.png';
                const card = document.createElement('div');
                card.className = 'product-card';
                card.onclick = () => addToCart(p.id, p.name, price);
                card.innerHTML = `<div class="product-image"><img src="${imgUrl}" onerror="this.src='/practicas/punto-venta/assets/img/no-image.png'"></div>
                          <div class="product-code">${p.code}</div>
                          <div class="product-name">${p.name}</div>
                          <div class="product-price">RD$ ${price.toFixed(2)}</div>
                          <div class="product-stock">Stock: ${stock}</div>`;
                grid.appendChild(card);
            });
        }

        function addByBarcode() {
            const barcode = document.getElementById('barcode').value.trim();
            if (!barcode) return;
            fetch(`/practicas/punto-venta/api/pos_api.php?action=get_product_by_code&code=${encodeURIComponent(barcode)}`)
                .then(r => r.json()).then(p => {
                    if (p) {
                        addToCart(p.id, p.name, p.price);
                        document.getElementById('barcode').value = '';
                    } else alert('Producto no encontrado');
                });
        }

        function addToCart(id, name, price) {
            const existing = cart.find(i => i.id === id);
            existing ? existing.quantity++ : cart.push({
                id,
                name,
                price: parseFloat(price),
                quantity: 1
            });
            updateCart();
        }

        function updateCart() {
            const tbody = document.getElementById('cartBody');
            tbody.innerHTML = '';
            if (cart.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">No hay productos en el carrito</td></tr>';
                updateTotals(0);
                return;
            }
            let subtotal = 0;
            cart.forEach((item, idx) => {
                const sub = item.price * item.quantity;
                subtotal += sub;
                tbody.innerHTML +=
                    `<tr><td>${item.name}</td><td><input type="number" class="quantity-input" value="${item.quantity}" onchange="updateQuantity(${idx}, this.value)"></td>
                            <td>RD$ ${item.price.toFixed(2)}</td><td>RD$ ${sub.toFixed(2)}</td>
                            <td><button class="remove-item" onclick="removeFromCart(${idx})"><i class="fas fa-trash"></i></button></td></tr>`;
            });
            updateTotals(subtotal);
        }

        function updateTotals(subtotal) {
            const tax = subtotal * 0.18,
                total = subtotal + tax;
            document.getElementById('subtotal').innerText = `RD$ ${subtotal.toFixed(2)}`;
            document.getElementById('tax').innerText = `RD$ ${tax.toFixed(2)}`;
            document.getElementById('total').innerText = `RD$ ${total.toFixed(2)}`;
        }

        function updateQuantity(idx, qty) {
            qty = parseInt(qty);
            if (qty <= 0) removeFromCart(idx);
            else {
                cart[idx].quantity = qty;
                updateCart();
            }
        }

        function removeFromCart(idx) {
            cart.splice(idx, 1);
            updateCart();
        }

        function voidLastItem() {
            if (cart.length) {
                cart.pop();
                updateCart();
            } else alert('No hay productos');
        }

        function clearCart() {
            if (confirm('¿Limpiar carrito?')) {
                cart = [];
                updateCart();
            }
        }

        // ========== CLIENTES ==========
        function searchClient() {
            const search = document.getElementById('clientSearch').value.trim();
            if (!search) {
                alert('Ingrese un nombre o RNC');
                return;
            }
            fetch(`/practicas/punto-venta/api/pos_api.php?action=search_clients&term=${encodeURIComponent(search)}`)
                .then(r => r.json()).then(data => {
                    if (data && data.length === 1) selectClient(data[0]);
                    else if (data && data.length > 1) {
                        let msg = 'Seleccione:\n';
                        data.forEach((c, i) => msg += `${i+1}. ${c.name} - ${c.rnc || 'Sin RNC'}\n`);
                        const sel = prompt(msg);
                        if (sel && data[sel - 1]) selectClient(data[sel - 1]);
                    } else alert('Cliente no encontrado');
                });
        }

        function selectClient(client) {
            currentClient = client;
            document.getElementById('clientId').value = client.id;
            document.getElementById('clientDetails').style.display = 'block';
            document.getElementById('clientName').innerText = client.name;
            document.getElementById('clientRnc').innerText = client.rnc || 'Sin RNC';
            document.getElementById('clientSearch').value = '';
        }

        function removeClient() {
            currentClient = null;
            document.getElementById('clientId').value = '';
            document.getElementById('clientDetails').style.display = 'none';
        }

        function showClientModal() {
            document.getElementById('clientModal').style.display = 'flex';
        }

        function saveClient() {
            const data = {
                name: document.getElementById('modalName').value,
                rnc: document.getElementById('modalRnc').value || null,
                email: document.getElementById('modalEmail').value || null,
                phone: document.getElementById('modalPhone').value || null,
                address: document.getElementById('modalAddress').value || null
            };
            if (!data.name) {
                alert('El nombre es requerido');
                return;
            }
            fetch('/practicas/punto-venta/api/clients_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(r => r.json()).then(res => {
                    if (res.success) {
                        alert('Cliente guardado');
                        selectClient(res.client);
                        document.getElementById('clientModal').style.display = 'none';
                        document.getElementById('modalRnc').value = '';
                        document.getElementById('modalName').value = '';
                        document.getElementById('modalEmail').value = '';
                        document.getElementById('modalPhone').value = '';
                        document.getElementById('modalAddress').value = '';
                    } else alert('Error: ' + res.message);
                });
        }

        // ========== VENTA ==========
        function showConfirmModal() {
            if (cart.length === 0) {
                alert('No hay productos');
                return;
            }
            document.getElementById('confirmTotal').innerText = document.getElementById('total').innerText;
            document.getElementById('confirmItems').innerText = cart.length;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        function confirmSale() {
            console.log('=== INICIANDO CONFIRMACIÓN DE VENTA ===');
            console.log('Carrito actual:', cart);

            if (cart.length === 0) {
                alert('No hay productos en el carrito');
                return;
            }

            const clientId = document.getElementById('clientId').value || null;
            console.log('Cliente ID:', clientId);

            const data = {
                client_id: clientId,
                payment_method: 'cash',
                items: cart.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    price: item.price,
                    subtotal: item.price * item.quantity
                }))
            };

            console.log('Datos a enviar:', JSON.stringify(data, null, 2));

            const btn = document.querySelector('#confirmModal .btn-save');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
            btn.disabled = true;

            fetch('/practicas/punto-venta/api/pos_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'process_sale',
                        data: data
                    })
                })
                .then(response => {
                    console.log('Respuesta HTTP status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(res => {
                    console.log('Respuesta del servidor:', res);
                    if (res.success) {
                        alert('Venta procesada exitosamente');
                        showTicket(res);
                        cart = [];
                        updateCart();
                        document.getElementById('confirmModal').style.display = 'none';
                        loadProducts();
                    } else {
                        alert('Error: ' + (res.message || 'Error desconocido'));
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error detallado:', error);
                    alert('Error al procesar la venta: ' + error.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        }

        function showTicket(sale) {
            const now = new Date();
            const clienteNombre = currentClient ? currentClient.name : 'Consumidor Final';
            const itemsHtml = sale.items.map(i =>
                `<div class="ticket-item"><span>${i.quantity}x ${i.name}</span><span>RD$ ${(i.price * i.quantity).toFixed(2)}</span></div>`
            ).join('');
            const ticketHtml = `
        <div class="ticket">
            <div class="ticket-header"><h3>PUNTO DE VENTA</h3><p>Factura: ${sale.invoice_number}</p><p>Fecha: ${now.toLocaleDateString('es-DO')} ${now.toLocaleTimeString('es-DO')}</p>
            <p>Vendedor: <?php echo $_SESSION['full_name'] ?? 'Administrador'; ?></p><p>Cliente: ${clienteNombre}</p></div>
            <div class="ticket-items">${itemsHtml}</div>
            <div class="ticket-total">
                <div class="ticket-item"><span>Subtotal:</span><span>RD$ ${sale.subtotal.toFixed(2)}</span></div>
                <div class="ticket-item"><span>ITBIS (18%):</span><span>RD$ ${sale.tax.toFixed(2)}</span></div>
                <div class="ticket-item"><strong>TOTAL:</strong><strong>RD$ ${sale.total.toFixed(2)}</strong></div>
            </div>
            <div class="ticket-footer"><p>¡Gracias por su compra!</p></div>
        </div>`;
            document.getElementById('ticketBody').innerHTML = ticketHtml;
            document.getElementById('ticketModal').style.display = 'flex';
        }

        function printTicket() {
            const printContents = document.getElementById('ticketBody').innerHTML;
            const originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }

        function closeTicket() {
            document.getElementById('ticketModal').style.display = 'none';
            loadProducts();
        }

        // ========== EVENTOS ==========
        document.getElementById('searchBtn')?.addEventListener('click', searchProducts);
        document.getElementById('productSearch')?.addEventListener('keyup', e => {
            if (e.key === 'Enter') searchProducts();
        });
        document.getElementById('addByBarcode')?.addEventListener('click', addByBarcode);
        document.getElementById('barcode')?.addEventListener('keyup', e => {
            if (e.key === 'Enter') addByBarcode();
        });
        document.getElementById('clearCart')?.addEventListener('click', clearCart);
        document.getElementById('voidLastItem')?.addEventListener('click', voidLastItem);
        document.getElementById('processSale')?.addEventListener('click', showConfirmModal);
        document.getElementById('searchClientBtn')?.addEventListener('click', searchClient);
        document.getElementById('newClientBtn')?.addEventListener('click', showClientModal);
        document.getElementById('removeClientBtn')?.addEventListener('click', removeClient);
        document.getElementById('confirmSaleBtn')?.addEventListener('click', confirmSale);

        // Cerrar modales
        document.querySelectorAll('.close, .btn-cancel').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.modal').style.display = 'none';
            });
        });
        window.onclick = event => {
            if (event.target.classList?.contains('modal')) event.target.style.display = 'none';
        };
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.querySelectorAll('.modal').forEach(m => m.style.display = 'none');
        });

        // ========== FECHA/HORA ==========
        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentDate').innerText = now.toLocaleDateString('es-DO');
            document.getElementById('currentTime').innerText = now.toLocaleTimeString('es-DO');
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Inicializar
        loadProducts();
    </script>

</body>

</html>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>