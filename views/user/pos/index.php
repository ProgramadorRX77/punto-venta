<?php
require_once __DIR__ . '/../../../controllers/AuthController.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/session.php';

// Verificar sesión
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    header('Location: /practicas/punto-venta/views/login/index.php');
    exit();
}

$page_title = 'Punto de Venta';

// Cargar productos directamente con PHP
$db = new Database();
$conn = $db->getConnection();

$query = "SELECT id, code, name, price, stock, image_url 
          FROM products 
          WHERE is_active = 1 AND stock > 0 
          ORDER BY name ASC";

$stmt = $conn->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once __DIR__ . '/../../../includes/header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta - Ferretería Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
        }

        .pos-header {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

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

        .pos-cart {
            background: white;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }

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

        .cart-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .client-section {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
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
        }

        .btn-primary {
            background: #10b981;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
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

        .cart-totals {
            padding: 15px 20px;
            border-top: 2px solid #e2e8f0;
            background: #f8fafc;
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

        .cart-actions {
            padding: 15px 20px;
            display: flex;
            gap: 10px;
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
        }

        .btn-void-item {
            flex: 1;
            background: #ef4444;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-clear {
            background: #64748b;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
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

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            width: 500px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .close {
            font-size: 24px;
            cursor: pointer;
        }

        .btn-cancel {
            background: #64748b;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-save {
            background: #10b981;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        /* Ticket */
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

        @media (max-width: 768px) {
            .pos-main {
                grid-template-columns: 1fr;
                height: auto;
            }
        }
    </style>
</head>

<body>
    <div class="pos-container">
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
            <a href="/practicas/ferreteria/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>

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
                        $imageUrl = '/practicas/ferreteria/assets/img/no-image.png';
                        if (!empty($product['image_url'])) {
                            if (strpos($product['image_url'], '/') === 0) {
                                $imageUrl = $product['image_url'];
                            } else {
                                $imageUrl = '/practicas/ferreteria/uploads/products/' . $product['image_url'];
                            }
                        }
                        ?>
                        <div class="product-card"
                            onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)">
                            <div class="product-image">
                                <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                    onerror="this.src='/practicas/ferreteria/assets/img/no-image.png'">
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
                        <button id="newClientBtn" class="btn-small btn-primary"><i class="fas fa-plus"></i>
                            Nuevo</button>
                    </div>
                    <div id="clientDetails" style="display: none; margin-top: 10px;">
                        <div
                            style="background:#e8f5e9; padding:10px; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <strong id="clientName"></strong><br>
                                <small id="clientRnc"></small>
                            </div>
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

                <div class="cart-actions">
                    <button id="processSale" class="btn-process"><i class="fas fa-check-circle"></i> Procesar
                        Venta</button>
                    <button id="voidLastItem" class="btn-void-item"><i class="fas fa-undo-alt"></i> Anular
                        Último</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cliente -->
    <div id="clientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nuevo Cliente</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group"><label>RNC:</label><input type="text" id="modalRnc" maxlength="11"></div>
                <div class="form-group"><label>Nombre *:</label><input type="text" id="modalName" required></div>
                <div class="form-group"><label>Email:</label><input type="email" id="modalEmail"></div>
                <div class="form-group"><label>Teléfono:</label><input type="text" id="modalPhone"></div>
                <div class="form-group"><label>Dirección:</label><textarea id="modalAddress" rows="2"></textarea></div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel">Cancelar</button>
                <button class="btn-save" onclick="saveClient()">Guardar</button>
            </div>
        </div>
    </div>

    <!-- Modal Confirmación Venta -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirmar Venta</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de procesar esta venta?</p>
                <p><strong>Total:</strong> <span id="confirmTotal"></span></p>
                <p><strong>Productos:</strong> <span id="confirmItems"></span></p>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel">Cancelar</button>
                <button class="btn-save" onclick="processSale()">Confirmar</button>
            </div>
        </div>
    </div>

    <!-- Modal Ticket/Factura -->
    <div id="ticketModal" class="modal">
        <div class="modal-content" style="width: 400px;">
            <div class="modal-header">
                <h3>Factura de Venta</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body" id="ticketBody"></div>
            <div class="modal-footer">
                <button class="btn-save" onclick="printTicket()"><i class="fas fa-print"></i> Imprimir</button>
                <button class="btn-cancel" onclick="closeTicket()">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let currentClient = null;
        let lastSale = null;

        // ========== CARRITO ==========
        function addToCart(id, name, price) {
            const existing = cart.find(item => item.id === id);
            if (existing) existing.quantity++;
            else cart.push({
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
            cart.forEach((item, index) => {
                const itemSubtotal = item.price * item.quantity;
                subtotal += itemSubtotal;
                tbody.innerHTML += `
                    <tr>
                        <td>${item.name}</td>
                        <td><input type="number" class="quantity-input" value="${item.quantity}" onchange="updateQuantity(${index}, this.value)"></td>
                        <td>RD$ ${item.price.toFixed(2)}</td>
                        <td>RD$ ${itemSubtotal.toFixed(2)}</td>
                        <td><button class="remove-item" onclick="removeFromCart(${index})"><i class="fas fa-trash"></i></button></td>
                    </tr>
                `;
            });
            updateTotals(subtotal);
        }

        function updateTotals(subtotal) {
            const tax = subtotal * 0.18;
            const total = subtotal + tax;
            document.getElementById('subtotal').innerText = `RD$ ${subtotal.toFixed(2)}`;
            document.getElementById('tax').innerText = `RD$ ${tax.toFixed(2)}`;
            document.getElementById('total').innerText = `RD$ ${total.toFixed(2)}`;
        }

        function updateQuantity(index, quantity) {
            quantity = parseInt(quantity);
            if (quantity <= 0) removeFromCart(index);
            else {
                cart[index].quantity = quantity;
                updateCart();
            }
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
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
            if (!search) return;
            fetch(`/practicas/ferreteria/api/pos_api.php?action=search_clients&term=${encodeURIComponent(search)}`)
                .then(res => res.json())
                .then(clients => {
                    if (clients.length === 1) selectClient(clients[0]);
                    else if (clients.length > 1) {
                        let msg = 'Seleccione:\n';
                        clients.forEach((c, i) => msg += `${i+1}. ${c.name} - ${c.rnc || 'Sin RNC'}\n`);
                        const sel = prompt(msg);
                        if (sel && clients[sel - 1]) selectClient(clients[sel - 1]);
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

        function closeModal() {
            document.querySelectorAll('.modal').forEach(m => m.style.display = 'none');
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

            console.log('Enviando cliente:', data);

            fetch('/practicas/ferreteria/api/clients_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(res => {
                    console.log('Respuesta:', res);
                    if (res.success) {
                        alert('Cliente guardado exitosamente');
                        selectClient(res.client);
                        closeModal();
                        // Limpiar formulario
                        document.getElementById('modalRnc').value = '';
                        document.getElementById('modalName').value = '';
                        document.getElementById('modalEmail').value = '';
                        document.getElementById('modalPhone').value = '';
                        document.getElementById('modalAddress').value = '';
                    } else {
                        alert('Error: ' + res.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al guardar el cliente');
                });
        }


        // ========== VENTA ==========
        function showConfirmModal() {
            if (cart.length === 0) return alert('No hay productos');
            document.getElementById('confirmTotal').innerText = document.getElementById('total').innerText;
            document.getElementById('confirmItems').innerText = cart.length;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        function processSale() {
            const clientId = document.getElementById('clientId').value;
            const data = {
                client_id: clientId && clientId !== '' ? parseInt(clientId) : null,
                payment_method: 'cash',
                items: cart.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    price: item.price,
                    subtotal: item.price * item.quantity
                }))
            };

            console.log('Enviando venta:', data);

            fetch('/practicas/ferreteria/api/pos_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'process_sale',
                        data: data
                    })
                })
                .then(response => response.json())
                .then(res => {
                    console.log('Respuesta venta:', res);
                    if (res.success) {
                        lastSale = res;
                        showTicket(res);
                        cart = [];
                        updateCart();
                        document.getElementById('confirmModal').style.display = 'none';
                    } else {
                        alert('Error: ' + res.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al procesar la venta');
                });
        }

        function showTicket(sale) {
            const now = new Date();
            const clienteNombre = currentClient ? currentClient.name : 'Consumidor Final';
            const clienteRnc = currentClient && currentClient.rnc ? currentClient.rnc : 'N/A';

            let itemsHtml = '';
            if (sale.items && sale.items.length > 0) {
                itemsHtml = sale.items.map(item => `
            <div class="ticket-item">
                <span>${item.quantity}x ${item.name || item.product_name}</span>
                <span>RD$ ${(parseFloat(item.price) * parseInt(item.quantity)).toFixed(2)}</span>
            </div>
        `).join('');
            } else {
                itemsHtml = '<div class="ticket-item">No hay detalles disponibles</div>';
            }

            const ticketHtml = `
        <div class="ticket">
            <div class="ticket-header">
                <h3>FERRETERÍA PRO</h3>
                <p>Factura: ${sale.invoice_number}</p>
                <p>Fecha: ${now.toLocaleDateString('es-DO')} ${now.toLocaleTimeString('es-DO')}</p>
                <p>Vendedor: <?php echo $_SESSION['full_name'] ?? 'Administrador'; ?></p>
                <p>Cliente: ${clienteNombre}</p>
                <p>RNC: ${clienteRnc}</p>
            </div>
            <div class="ticket-items">
                ${itemsHtml}
            </div>
            <div class="ticket-total">
                <div class="ticket-item"><span>Subtotal:</span><span>RD$ ${parseFloat(sale.subtotal).toFixed(2)}</span></div>
                <div class="ticket-item"><span>ITBIS (18%):</span><span>RD$ ${parseFloat(sale.tax).toFixed(2)}</span></div>
                <div class="ticket-item"><strong>TOTAL:</strong><strong>RD$ ${parseFloat(sale.total).toFixed(2)}</strong></div>
            </div>
            <div class="ticket-footer">
                <p>¡Gracias por su compra!</p>
                <p>Este ticket es válido como factura</p>
            </div>
        </div>
    `;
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
            location.reload();
        }

        // ========== BÚSQUEDA ==========
        function searchProducts() {
            const search = document.getElementById('productSearch').value.trim();
            if (!search) return location.reload();

            fetch(`/practicas/ferreteria/api/pos_api.php?action=search_products&term=${encodeURIComponent(search)}`)
                .then(res => res.json())
                .then(products => {
                    const grid = document.getElementById('productsGrid');
                    grid.innerHTML = '';
                    products.forEach(p => {
                        let imgUrl = p.image_url && p.image_url !== '' ? p.image_url :
                            '/practicas/ferreteria/assets/img/no-image.png';
                        grid.innerHTML += `
                            <div class="product-card" onclick="addToCart(${p.id}, '${p.name}', ${p.price})">
                                <div class="product-image"><img src="${imgUrl}" onerror="this.src='/practicas/ferreteria/assets/img/no-image.png'"></div>
                                <div class="product-code">${p.code}</div>
                                <div class="product-name">${p.name}</div>
                                <div class="product-price">RD$ ${parseFloat(p.price).toFixed(2)}</div>
                                <div class="product-stock">Stock: ${p.stock}</div>
                            </div>
                        `;
                    });
                });
        }

        function addByBarcode() {
            const barcode = document.getElementById('barcode').value.trim();
            if (!barcode) return;
            fetch(`/practicas/ferreteria/api/pos_api.php?action=get_product_by_code&code=${encodeURIComponent(barcode)}`)
                .then(res => res.json())
                .then(p => {
                    if (p) {
                        addToCart(p.id, p.name, p.price);
                        document.getElementById('barcode').value = '';
                    } else alert('Producto no encontrado');
                });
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
        document.querySelectorAll('.close, .btn-cancel').forEach(btn => btn.addEventListener('click', closeModal));
        window.onclick = e => {
            if (e.target.classList?.contains('modal')) closeModal();
        };

        // ========== FECHA/HORA ==========
        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentDate').innerText = now.toLocaleDateString('es-DO');
            document.getElementById('currentTime').innerText = now.toLocaleTimeString('es-DO');
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);
    </script>
</body>

</html>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>