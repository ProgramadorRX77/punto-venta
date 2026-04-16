// assets/js/user/pos.js
let cart = [];

document.addEventListener('DOMContentLoaded', function () {
    cargarProductos();
    setInterval(actualizarHora, 1000);

    document.getElementById('searchBtn')?.addEventListener('click', buscarProductos);
    document.getElementById('addByBarcode')?.addEventListener('click', agregarPorCodigo);
    document.getElementById('clearCart')?.addEventListener('click', limpiarCarrito);
    document.getElementById('processSale')?.addEventListener('click', procesarVenta);
    document.getElementById('voidLastItem')?.addEventListener('click', anularUltimo);
});

function cargarProductos() {
    const grid = document.getElementById('productsGrid');
    grid.innerHTML = '<div class="loading">Cargando...</div>';

    fetch('/practicas/punto-venta/api/pos_api.php?action=get_products')
        .then(res => res.json())
        .then(productos => {
            grid.innerHTML = '';
            productos.forEach(p => {
                const urlImg = p.image_url && p.image_url !== '' ? p.image_url : '/practicas/punto-venta/assets/img/no-image.png';
                grid.innerHTML += `
                    <div class="product-card" onclick="agregarAlCarrito(${p.id}, '${p.name}', ${p.price})">
                        <div style="height:100px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; border-radius:8px; margin-bottom:8px;">
                            <img src="${urlImg}" style="max-width:80%; max-height:80%;" onerror="this.src='/practicas/punto-venta/assets/img/no-image.png'">
                        </div>
                        <div class="product-code">${p.code}</div>
                        <div class="product-name">${p.name}</div>
                        <div class="product-price">RD$ ${parseFloat(p.price).toFixed(2)}</div>
                        <div class="product-stock">Stock: ${p.stock}</div>
                    </div>
                `;
            });
        })
        .catch(err => grid.innerHTML = '<div class="loading" style="color:red;">Error al cargar</div>');
}

function buscarProductos() {
    const term = document.getElementById('productSearch').value;
    if (!term) return cargarProductos();

    const grid = document.getElementById('productsGrid');
    grid.innerHTML = '<div class="loading">Buscando...</div>';

    fetch(`/ppunto-venta/api/pos_api.php?action=search_products&term=${term}`)
        .then(res => res.json())
        .then(productos => {
            grid.innerHTML = '';
            productos.forEach(p => {
                const urlImg = p.image_url && p.image_url !== '' ? p.image_url : '/practicas/punto-venta
                    / assets / img / no - image.png';
                grid.innerHTML += `
                    <div class="product-card" onclick="agregarAlCarrito(${p.id}, '${p.name}', ${p.price})">
                        <div style="height:100px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; border-radius:8px; margin-bottom:8px;">
                            <img src="${urlImg}" style="max-width:80%; max-height:80%;" onerror="this.src='/ppunto-venta/assets/img/no-image.png'">
                        </div>
                        <div class="product-code">${p.code}</div>
                        <div class="product-name">${p.name}</div>
                        <div class="product-price">RD$ ${parseFloat(p.price).toFixed(2)}</div>
                        <div class="product-stock">Stock: ${p.stock}</div>
                    </div>
                `;
            });
        });
}

function agregarPorCodigo() {
    const codigo = document.getElementById('barcode').value;
    if (!codigo) return;

    fetch(`/practicas/punto-venta/api/pos_api.php?action=get_product_by_code&code=${codigo}`)
        .then(res => res.json())
        .then(p => {
            if (p) agregarAlCarrito(p.id, p.name, p.price);
            document.getElementById('barcode').value = '';
        });
}

function agregarAlCarrito(id, nombre, precio) {
    const existente = cart.find(i => i.id === id);
    if (existente) existente.cantidad++;
    else cart.push({ id, nombre, precio: parseFloat(precio), cantidad: 1 });
    actualizarCarrito();
}

function actualizarCarrito() {
    const tbody = document.getElementById('cartBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (cart.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">No hay productos</td></tr>';
        document.getElementById('subtotal').innerText = 'RD$ 0.00';
        document.getElementById('tax').innerText = 'RD$ 0.00';
        document.getElementById('total').innerText = 'RD$ 0.00';
        return;
    }

    let subtotal = 0;
    cart.forEach((item, idx) => {
        const sub = item.precio * item.cantidad;
        subtotal += sub;
        tbody.innerHTML += `
            <tr>
                <td>${item.nombre}</td>
                <td><input type="number" value="${item.cantidad}" style="width:60px" onchange="cambiarCantidad(${idx}, this.value)"></td>
                <td>RD$ ${item.precio.toFixed(2)}</td>
                <td>RD$ ${sub.toFixed(2)}</td>
                <td><button onclick="eliminarDelCarrito(${idx})">🗑️</button></td>
            </tr>
        `;
    });

    const impuesto = subtotal * 0.18;
    const total = subtotal + impuesto;
    document.getElementById('subtotal').innerText = `RD$ ${subtotal.toFixed(2)}`;
    document.getElementById('tax').innerText = `RD$ ${impuesto.toFixed(2)}`;
    document.getElementById('total').innerText = `RD$ ${total.toFixed(2)}`;
}

function cambiarCantidad(idx, cant) {
    if (cant <= 0) cart.splice(idx, 1);
    else cart[idx].cantidad = parseInt(cant);
    actualizarCarrito();
}

function eliminarDelCarrito(idx) {
    cart.splice(idx, 1);
    actualizarCarrito();
}

function anularUltimo() {
    cart.pop();
    actualizarCarrito();
}

function limpiarCarrito() {
    if (confirm('¿Limpiar carrito?')) {
        cart = [];
        actualizarCarrito();
    }
}

function procesarVenta() {
    if (cart.length === 0) return alert('Carrito vacío');
    if (!confirm('¿Procesar venta?')) return;

    const data = {
        client_id: document.getElementById('clientId')?.value || null,
        payment_method: 'cash',
        items: cart.map(i => ({ product_id: i.id, quantity: i.cantidad, price: i.precio, subtotal: i.precio * i.cantidad }))
    };

    fetch('/practicas/punto-venta/api/pos_api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'process_sale', data })
    })
        .then(res => res.json())
        .then(r => {
            if (r.success) {
                alert('Venta exitosa');
                cart = [];
                actualizarCarrito();
                cargarProductos();
            } else alert('Error: ' + r.message);
        });
}

function actualizarHora() {
    const ahora = new Date();
    document.getElementById('currentDate') && (document.getElementById('currentDate').innerText = ahora.toLocaleDateString('es-DO'));
    document.getElementById('currentTime') && (document.getElementById('currentTime').innerText = ahora.toLocaleTimeString('es-DO'));
}