<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta - Refaccionaría</title>
    <script src="https://cdn.tailwindcss.com"></script>


    <style>
        body {
            box-sizing: border-box;
        }

        .custom-blue {
            background-color: #1e3a8a;
        }

        .custom-blue-light {
            background-color: #3b82f6;
        }

        .custom-blue-hover {
            background-color: #1e40af;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">

    <!-- header -->
    <header class="custom-blue text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Refaccionaría Ahuatepec</h1>
            <div class="text-sm">
                <span id="currentDate"></span> | <span
                    id="currentTime"></span> |
                <a href="php/controlador_cerrar_sesion.php">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white shadow-md border-b-2 border-blue-900">
        <div class="container mx-auto px-4">
            <div class="flex space-x-8">
                <button onclick="showSection('ventas')"
                    class="nav-btn py-4 px-6 text-blue-900 border-b-2 border-blue-900 font-semibold">
                    Ventas
                </button>
                <button onclick="showSection('consultas')"
                    class="nav-btn py-4 px-6 text-gray-600 hover:text-blue-900 font-semibold">
                    Consultas
                </button>
                <button onclick="showSection('inventario')"
                    class="nav-btn py-4 px-6 text-gray-600 hover:text-blue-900 font-semibold">
                    Inventario
                </button>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <!-- Sección de Ventas -->
        <div id="ventas-section" class="section">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Panel de Búsqueda de Productos -->
                <div
                    class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-blue-900 mb-4">Nueva
                        Venta</h2>

                    <div class="mb-4">
                        <label
                            class="block text-sm font-medium text-gray-700 mb-2">Buscar
                            Producto</label>
                        <div class="flex gap-2">
                            <input type="text" id="searchProduct"
                                placeholder="Código o nombre del producto..."
                                class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button onclick="searchProduct()"
                                class="custom-blue text-white px-4 py-2 rounded-md hover:custom-blue-hover">
                                Buscar
                            </button>
                        </div>
                    </div>

                    <!-- Resultados de Búsqueda -->
                    <div id="searchResults" class="mb-6"></div>

                    <!-- Carrito de Compras -->
                    <div class="border-t pt-4">
                        <h3
                            class="text-lg font-semibold text-blue-900 mb-3">Carrito
                            de Compras</h3>
                        <div id="cart" class="space-y-2 mb-4">
                            <p class="text-gray-500 text-center py-4">No hay
                                productos en el carrito</p>
                        </div>
                    </div>
                </div>

                <!-- Panel de Total y Pago -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3
                        class="text-lg font-semibold text-blue-900 mb-4">Resumen
                        de Venta</h3>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span id="subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>IVA (16%):</span>
                            <span id="iva">$0.00</span>
                        </div>
                        <div
                            class="border-t pt-2 flex justify-between font-bold text-lg">
                            <span>Total:</span>
                            <span id="total">$0.00</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label
                            class="block text-sm font-medium text-gray-700 mb-2">Método
                            de Pago</label>
                        <select id="paymentMethod"
                            class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option
                                value="transferencia">Transferencia</option>
                        </select>
                    </div>

                    <div class="mb-4" id="cashPayment">
                        <label
                            class="block text-sm font-medium text-gray-700 mb-2">Pago
                            Recibido</label>
                        <input type="number" id="cashReceived"
                            placeholder="0.00"
                            class="w-full border border-gray-300 rounded-md px-3 py-2"
                            oninput="calculateChange()">
                        <div class="mt-2 text-sm">
                            <span>Cambio: </span>
                            <span id="change"
                                class="font-semibold">$0.00</span>
                        </div>
                    </div>

                    <button onclick="processSale()"
                        class="w-full custom-blue text-white py-3 rounded-md hover:custom-blue-hover font-semibold">
                        Procesar Venta
                    </button>
                </div>
            </div>
        </div>

        <!-- Sección de Consultas -->
        <div id="consultas-section" class="section hidden">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Consulta de
                    Precios</h2>

                <div class="mb-6">
                    <div class="flex gap-2 mb-4">
                        <input type="text" id="consultaSearch"
                            placeholder="Buscar por código, nombre o marca..."
                            class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button onclick="consultarPrecio()"
                            class="custom-blue text-white px-6 py-2 rounded-md hover:custom-blue-hover">
                            Consultar
                        </button>
                    </div>
                </div>

                <div id="consultaResults"></div>
            </div>
        </div>

        <!-- Sección de Inventario -->
        <div id="inventario-section" class="section hidden">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2
                    class="text-xl font-bold text-blue-900 mb-4">Inventario</h2>

                <div class="mb-4 flex gap-4">
                    <select id="categoryFilter" onchange="filterInventory()"
                        class="border border-gray-300 rounded-md px-3 py-2">
                        <option value>Todas las categorías</option>
                        <option value="motor">Motor</option>
                        <option value="frenos">Frenos</option>
                        <option value="suspension">Suspensión</option>
                        <option value="electrico">Eléctrico</option>
                        <option value="carroceria">Carrocería</option>
                    </select>
                    <select id="stockFilter" onchange="filterInventory()"
                        class="border border-gray-300 rounded-md px-3 py-2">
                        <option value>Todo el stock</option>
                        <option value="disponible">Disponible</option>
                        <option value="bajo">Stock bajo</option>
                        <option value="agotado">Agotado</option>
                    </select>
                </div>

                <div id="inventoryTable"></div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación -->
    <div id="saleModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-bold text-blue-900 mb-4">Venta
                Procesada</h3>
            <div id="saleDetails"></div>
            <button onclick="closeSaleModal()"
                class="w-full custom-blue text-white py-2 rounded-md hover:custom-blue-hover mt-4">
                Cerrar
            </button>
        </div>
    </div>

    <script>
        // Base de datos simulada
        const products = [{
                id: 1,
                code: 'BRK001',
                name: 'Pastillas de Freno Delanteras',
                brand: 'Brembo',
                price: 850,
                stock: 15,
                category: 'frenos'
            },
            {
                id: 2,
                code: 'ENG002',
                name: 'Filtro de Aceite',
                brand: 'Mann',
                price: 120,
                stock: 45,
                category: 'motor'
            },
            {
                id: 3,
                code: 'SUS003',
                name: 'Amortiguador Delantero',
                brand: 'Monroe',
                price: 1200,
                stock: 8,
                category: 'suspension'
            },
            {
                id: 4,
                code: 'ELE004',
                name: 'Batería 12V 60Ah',
                brand: 'LTH',
                price: 1800,
                stock: 12,
                category: 'electrico'
            },
            {
                id: 5,
                code: 'CAR005',
                name: 'Espejo Lateral Derecho',
                brand: 'Original',
                price: 650,
                stock: 6,
                category: 'carroceria'
            },
            {
                id: 6,
                code: 'BRK006',
                name: 'Disco de Freno',
                brand: 'Brembo',
                price: 450,
                stock: 20,
                category: 'frenos'
            },
            {
                id: 7,
                code: 'ENG007',
                name: 'Bujías (Set 4)',
                brand: 'NGK',
                price: 280,
                stock: 30,
                category: 'motor'
            },
            {
                id: 8,
                code: 'SUS008',
                name: 'Resorte Helicoidal',
                brand: 'KYB',
                price: 380,
                stock: 25,
                category: 'suspension'
            },
            {
                id: 9,
                code: 'ELE009',
                name: 'Alternador',
                brand: 'Bosch',
                price: 2200,
                stock: 5,
                category: 'electrico'
            },
            {
                id: 10,
                code: 'CAR010',
                name: 'Parachoques Delantero',
                brand: 'Original',
                price: 3500,
                stock: 3,
                category: 'carroceria'
            }
        ];

        let cart = [];
        let saleCounter = 1;

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            setInterval(updateDateTime, 1000);
            showInventory();
        });

        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentDate').textContent = now.toLocaleDateString('es-ES');
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('es-ES');
        }

        function showSection(section) {
            // Ocultar todas las secciones
            document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));

            // Mostrar la sección seleccionada
            document.getElementById(section + '-section').classList.remove('hidden');

            // Actualizar navegación
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('border-b-2', 'border-blue-900', 'text-blue-900');
                btn.classList.add('text-gray-600');
            });

            event.target.classList.add('border-b-2', 'border-blue-900', 'text-blue-900');
            event.target.classList.remove('text-gray-600');
        }

        function searchProduct() {
            const query = document.getElementById('searchProduct').value.toLowerCase();
            const results = products.filter(p =>
                p.code.toLowerCase().includes(query) ||
                p.name.toLowerCase().includes(query) ||
                p.brand.toLowerCase().includes(query)
            );

            displaySearchResults(results);
        }

        function displaySearchResults(results) {
            const container = document.getElementById('searchResults');

            if (results.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">No se encontraron productos</p>';
                return;
            }

            container.innerHTML = results.map(product => `
                <div class="border rounded-lg p-3 mb-2 flex justify-between items-center">
                    <div>
                        <div class="font-semibold">${product.name}</div>
                        <div class="text-sm text-gray-600">${product.code} - ${product.brand}</div>
                        <div class="text-sm ${product.stock > 0 ? 'text-green-600' : 'text-red-600'}">
                            Stock: ${product.stock}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-lg">$${product.price.toFixed(2)}</div>
                        <button onclick="addToCart(${product.id})" 
                                ${product.stock === 0 ? 'disabled' : ''}
                                class="custom-blue text-white px-3 py-1 rounded text-sm hover:custom-blue-hover disabled:bg-gray-400">
                            ${product.stock === 0 ? 'Agotado' : 'Agregar'}
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                if (existingItem.quantity < product.stock) {
                    existingItem.quantity++;
                } else {
                    alert('No hay suficiente stock disponible');
                    return;
                }
            } else {
                cart.push({
                    ...product,
                    quantity: 1
                });
            }

            updateCart();
        }

        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCart();
        }

        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            const product = products.find(p => p.id === productId);

            if (item) {
                const newQuantity = item.quantity + change;
                if (newQuantity <= 0) {
                    removeFromCart(productId);
                } else if (newQuantity <= product.stock) {
                    item.quantity = newQuantity;
                    updateCart();
                } else {
                    alert('No hay suficiente stock disponible');
                }
            }
        }

        function updateCart() {
            const cartContainer = document.getElementById('cart');

            if (cart.length === 0) {
                cartContainer.innerHTML = '<p class="text-gray-500 text-center py-4">No hay productos en el carrito</p>';
            } else {
                cartContainer.innerHTML = cart.map(item => `
                    <div class="border rounded-lg p-3 flex justify-between items-center">
                        <div class="flex-1">
                            <div class="font-semibold">${item.name}</div>
                            <div class="text-sm text-gray-600">${item.code}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="updateQuantity(${item.id}, -1)" class="bg-gray-200 px-2 py-1 rounded">-</button>
                            <span class="px-2">${item.quantity}</span>
                            <button onclick="updateQuantity(${item.id}, 1)" class="bg-gray-200 px-2 py-1 rounded">+</button>
                        </div>
                        <div class="text-right ml-4">
                            <div class="font-bold">$${(item.price * item.quantity).toFixed(2)}</div>
                            <button onclick="removeFromCart(${item.id})" class="text-red-600 text-sm">Eliminar</button>
                        </div>
                    </div>
                `).join('');
            }

            updateTotals();
        }

        function updateTotals() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const iva = subtotal * 0.16;
            const total = subtotal + iva;

            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('iva').textContent = `$${iva.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }

        function calculateChange() {
            const total = parseFloat(document.getElementById('total').textContent.replace('$', ''));
            const received = parseFloat(document.getElementById('cashReceived').value) || 0;
            const change = received - total;

            document.getElementById('change').textContent = `$${Math.max(0, change).toFixed(2)}`;
        }

        function processSale() {
            if (cart.length === 0) {
                alert('El carrito está vacío');
                return;
            }

            const total = parseFloat(document.getElementById('total').textContent.replace('$', ''));
            const paymentMethod = document.getElementById('paymentMethod').value;
            const cashReceived = parseFloat(document.getElementById('cashReceived').value) || 0;

            if (paymentMethod === 'efectivo' && cashReceived < total) {
                alert('El pago recibido es insuficiente');
                return;
            }

            // Actualizar stock
            cart.forEach(item => {
                const product = products.find(p => p.id === item.id);
                product.stock -= item.quantity;
            });

            // Mostrar modal de confirmación
            showSaleModal(total, paymentMethod, cashReceived);

            // Limpiar carrito
            cart = [];
            updateCart();
            document.getElementById('searchProduct').value = '';
            document.getElementById('searchResults').innerHTML = '';
            document.getElementById('cashReceived').value = '';
            document.getElementById('change').textContent = '$0.00';
        }

        function showSaleModal(total, paymentMethod, cashReceived) {
            const change = paymentMethod === 'efectivo' ? cashReceived - total : 0;

            document.getElementById('saleDetails').innerHTML = `
                <div class="space-y-2">
                    <p><strong>Venta #:</strong> ${saleCounter.toString().padStart(6, '0')}</p>
                    <p><strong>Total:</strong> $${total.toFixed(2)}</p>
                    <p><strong>Método de pago:</strong> ${paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1)}</p>
                    ${paymentMethod === 'efectivo' ? `
                        <p><strong>Pago recibido:</strong> $${cashReceived.toFixed(2)}</p>
                        <p><strong>Cambio:</strong> $${change.toFixed(2)}</p>
                    ` : ''}
                    <p class="text-green-600 font-semibold">¡Venta procesada exitosamente!</p>
                </div>
            `;

            document.getElementById('saleModal').classList.remove('hidden');
            document.getElementById('saleModal').classList.add('flex');

            saleCounter++;
        }

        function closeSaleModal() {
            document.getElementById('saleModal').classList.add('hidden');
            document.getElementById('saleModal').classList.remove('flex');
        }

        function consultarPrecio() {
            const query = document.getElementById('consultaSearch').value.toLowerCase();
            const results = products.filter(p =>
                p.code.toLowerCase().includes(query) ||
                p.name.toLowerCase().includes(query) ||
                p.brand.toLowerCase().includes(query)
            );

            const container = document.getElementById('consultaResults');

            if (results.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">No se encontraron productos</p>';
                return;
            }

            container.innerHTML = `
                <div class="grid gap-4">
                    ${results.map(product => `
                        <div class="border rounded-lg p-4 bg-gray-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-blue-900">${product.name}</h3>
                                    <p class="text-gray-600">Código: ${product.code}</p>
                                    <p class="text-gray-600">Marca: ${product.brand}</p>
                                    <p class="text-gray-600">Categoría: ${product.category}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-blue-900">$${product.price.toFixed(2)}</div>
                                    <div class="text-sm ${product.stock > 0 ? 'text-green-600' : 'text-red-600'}">
                                        ${product.stock > 0 ? `${product.stock} disponibles` : 'Agotado'}
                                    </div>
                                    ${product.stock <= 5 && product.stock > 0 ? '<div class="text-orange-600 text-sm">Stock bajo</div>' : ''}
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        function showInventory() {
            filterInventory();
        }

        function filterInventory() {
            const categoryFilter = document.getElementById('categoryFilter').value;
            const stockFilter = document.getElementById('stockFilter').value;

            let filteredProducts = products;

            if (categoryFilter) {
                filteredProducts = filteredProducts.filter(p => p.category === categoryFilter);
            }

            if (stockFilter === 'disponible') {
                filteredProducts = filteredProducts.filter(p => p.stock > 5);
            } else if (stockFilter === 'bajo') {
                filteredProducts = filteredProducts.filter(p => p.stock > 0 && p.stock <= 5);
            } else if (stockFilter === 'agotado') {
                filteredProducts = filteredProducts.filter(p => p.stock === 0);
            }

            const container = document.getElementById('inventoryTable');

            container.innerHTML = `
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="custom-blue text-white">
                                <th class="border border-gray-300 px-4 py-2 text-left">Código</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Producto</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Marca</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Categoría</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Precio</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Stock</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${filteredProducts.map(product => `
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2 font-mono">${product.code}</td>
                                    <td class="border border-gray-300 px-4 py-2">${product.name}</td>
                                    <td class="border border-gray-300 px-4 py-2">${product.brand}</td>
                                    <td class="border border-gray-300 px-4 py-2 capitalize">${product.category}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-right font-semibold">$${product.price.toFixed(2)}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">${product.stock}</td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <span class="px-2 py-1 rounded text-xs font-semibold ${
                                            product.stock === 0 ? 'bg-red-100 text-red-800' :
                                            product.stock <= 5 ? 'bg-orange-100 text-orange-800' :
                                            'bg-green-100 text-green-800'
                                        }">
                                            ${product.stock === 0 ? 'Agotado' : product.stock <= 5 ? 'Stock Bajo' : 'Disponible'}
                                        </span>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        }

        // Event listeners para Enter en campos de búsqueda
        document.getElementById('searchProduct').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchProduct();
            }
        });

        document.getElementById('consultaSearch').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                consultarPrecio();
            }
        });

        // Mostrar/ocultar campo de pago en efectivo
        document.getElementById('paymentMethod').addEventListener('change', function() {
            const cashPayment = document.getElementById('cashPayment');
            if (this.value === 'efectivo') {
                cashPayment.style.display = 'block';
            } else {
                cashPayment.style.display = 'none';
                document.getElementById('change').textContent = '$0.00';
            }
        });
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML = "window.__CF$cv$params={r:'9874a305d2925216',t:'MTc1OTI0NDkxOC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html>