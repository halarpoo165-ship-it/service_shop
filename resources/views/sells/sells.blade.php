<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sales & Invoice - Service Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-receipt text-green-600 mr-2"></i>Sales & Invoice
                </h1>
                <div class="text-gray-600">
                    <span class="font-semibold">Invoice Management</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Side - Product Selection -->
            <div class="lg:col-span-2">
                <!-- Product Selection Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-shopping-cart text-green-600 mr-2"></i>Select Products & Services
                    </h2>

                    <!-- Search Products -->
                    <div class="mb-4">
                        <input type="text" id="productSearch" placeholder="Search products by name or brand..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <!-- Products Grid -->
                    <div id="productsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto">
                        <!-- Products will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Right Side - Cart & Invoice -->
            <div>
                <!-- Cart Summary Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-list text-blue-600 mr-2"></i>Invoice Items
                    </h3>

                    <!-- Cart Items -->
                    <div id="cartItems" class="space-y-3 max-h-60 overflow-y-auto mb-4 border border-gray-200 rounded p-3">
                        <p class="text-gray-500 text-center py-4">No items added yet</p>
                    </div>

                    <!-- Subtotal -->
                    <div class="border-t border-gray-300 pt-3 mt-3">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-700 font-semibold">Subtotal:</span>
                            <span class="text-gray-800 font-bold">$<span id="subtotal">0.00</span></span>
                        </div>

                        <!-- Discount Section -->
                        <div class="mb-3">
                            <label class="block text-gray-700 font-semibold mb-2">Discount (Max 10%)</label>
                            <div class="flex gap-2">
                                <input type="number" id="discountPercent" placeholder="0" min="0" max="10" step="0.1" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <span class="text-gray-600 font-bold pt-2">%</span>
                            </div>
                        </div>

                        <!-- Discount Amount -->
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-700 font-semibold">Discount:</span>
                            <span class="text-red-600 font-bold">-$<span id="discountAmount">0.00</span></span>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between bg-green-50 p-3 rounded-lg mb-4">
                            <span class="text-gray-800 font-bold text-lg">Total:</span>
                            <span class="text-green-600 font-bold text-lg">$<span id="total">0.00</span></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <button onclick="clearCart()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                            <i class="fas fa-trash mr-1"></i>Clear
                        </button>
                        <button onclick="confirmInvoice()" id="invoiceBtn" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition" disabled>
                            <i class="fas fa-check-circle mr-1"></i>Confirm Invoice
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full mx-4 max-h-96 overflow-y-auto">
            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6 sticky top-0">
                <h3 class="text-2xl font-bold">Confirm Invoice</h3>
            </div>
            <div class="p-6">
                <!-- Invoice Summary -->
                <div class="space-y-3 mb-6">
                    <h4 class="font-bold text-gray-800 text-lg mb-3">Invoice Summary</h4>
                    <div id="confirmSummary" class="space-y-2 bg-gray-50 p-4 rounded-lg max-h-40 overflow-y-auto">
                        <!-- Summary items will be shown here -->
                    </div>
                </div>

                <!-- Totals -->
                <div class="border-t border-gray-300 pt-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 font-semibold">Subtotal:</span>
                        <span class="text-gray-800 font-bold">$<span id="confirmSubtotal">0.00</span></span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 font-semibold">Discount:</span>
                        <span class="text-red-600 font-bold">-$<span id="confirmDiscount">0.00</span></span>
                    </div>
                    <div class="flex justify-between bg-green-50 p-3 rounded-lg mb-4">
                        <span class="text-gray-800 font-bold text-lg">Total:</span>
                        <span class="text-green-600 font-bold text-lg">$<span id="confirmTotal">0.00</span></span>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button onclick="cancelConfirm()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button onclick="generateInvoice()" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-file-invoice mr-1"></i>Generate Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Generated Modal -->
    <div id="invoiceGeneratedModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6 text-center">
                <i class="fas fa-check-circle text-5xl mb-2"></i>
                <h3 class="text-2xl font-bold">Invoice Generated!</h3>
            </div>
            <div class="p-6 text-center">
                <p class="text-gray-600 mb-4">Your invoice has been successfully created.</p>
                <div class="bg-gray-50 p-4 rounded-lg mb-4">
                    <p class="text-sm text-gray-600">Invoice #</p>
                    <p id="invoiceNumber" class="text-2xl font-bold text-green-600">INV-0001</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="closeInvoiceModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                        Close
                    </button>
                    <button onclick="printInvoice()" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-print mr-1"></i>Print
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let allProducts = [];
        let cart = [];
        let currentInvoiceData = null;

        // Load products when page loads
        window.addEventListener('load', () => {
            loadProducts();
        });

        // Load products from API
        async function loadProducts() {
            try {
                const response = await fetch('/api/products');
                const result = await response.json();

                if (result.success) {
                    allProducts = result.data;
                    displayProducts(allProducts);
                }
            } catch (error) {
                console.error('Error loading products:', error);
                showAlert('Error loading products', 'error');
            }
        }

        // Display products in grid
        function displayProducts(products) {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '';

            if (products.length === 0) {
                grid.innerHTML = '<p class="text-gray-500 text-center py-4 col-span-2">No products found</p>';
                return;
            }

            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'bg-white p-4 rounded-lg border border-gray-200 cursor-pointer hover:shadow-md transition';
                productCard.innerHTML = `
                    <div class="flex gap-3 mb-3">
                        <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
                            ${product.image ? 
                                `<img src="${product.image}" alt="${product.name}" class="w-full h-full object-cover">` : 
                                `<i class="fas fa-box text-gray-400 text-2xl"></i>`
                            }
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-800 mb-1">${product.name}</p>
                            <p class="text-sm text-gray-600 mb-1">
                                <i class="fas fa-tag mr-1"></i>${product.brand || 'No Brand'}
                            </p>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">
                                <i class="fas fa-boxes mr-1"></i>Stock: ${product.stock}
                            </span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <p class="text-lg font-bold text-green-600">$${parseFloat(product.sellingprice).toFixed(2)}</p>
                    </div>
                    <button onclick="addToCart(${product.id})" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-3 rounded-lg transition text-sm">
                        <i class="fas fa-plus mr-1"></i>Add to Cart
                    </button>
                `;
                grid.appendChild(productCard);
            });
        }

        // Search products
        document.getElementById('productSearch').addEventListener('keyup', function() {
            const search = this.value.toLowerCase();
            const filtered = allProducts.filter(p => 
                p.name.toLowerCase().includes(search) ||
                (p.brand || '').toLowerCase().includes(search)
            );
            displayProducts(filtered);
        });

        // Add to cart
        function addToCart(productId) {
            const product = allProducts.find(p => p.id === productId);
            if (!product) return;

            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    sellingprice: parseFloat(product.sellingprice),
                    buyingprice: parseFloat(product.buyingprice),
                    quantity: 1
                });
            }

            updateCart();
            showAlert(`${product.name} added to cart`, 'success');
        }

        // Update cart display and calculations
        function updateCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            const discountPercent = parseFloat(document.getElementById('discountPercent').value) || 0;

            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<p class="text-gray-500 text-center py-4">No items added yet</p>';
                document.getElementById('invoiceBtn').disabled = true;
                return;
            }

            cartItemsDiv.innerHTML = '';
            let subtotal = 0;
            let totalCost = 0;

            cart.forEach((item, index) => {
                const itemTotal = item.sellingprice * item.quantity;
                const itemCost = item.buyingprice * item.quantity;
                subtotal += itemTotal;
                totalCost += itemCost;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'bg-gray-50 p-2 rounded flex justify-between items-center text-sm';
                itemDiv.innerHTML = `
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">${item.name}</p>
                        <p class="text-gray-600">$${item.sellingprice.toFixed(2)} × ${item.quantity}</p>
                    </div>
                    <div class="text-right mr-2">
                        <p class="font-bold text-gray-800">$${itemTotal.toFixed(2)}</p>
                    </div>
                    <button onclick="removeFromCart(${index})" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                cartItemsDiv.appendChild(itemDiv);
            });

            // Calculate totals
            const discount = (subtotal * discountPercent) / 100;
            const total = subtotal - discount;
            const profit = total - totalCost;

            // Update display
            document.getElementById('subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('discountAmount').textContent = discount.toFixed(2);
            document.getElementById('total').textContent = total.toFixed(2);

            // Enable/disable invoice button
            document.getElementById('invoiceBtn').disabled = cart.length === 0;
        }

        // Remove from cart
        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCart();
        }

        // Clear cart
        function clearCart() {
            if (confirm('Clear all items from cart?')) {
                cart = [];
                document.getElementById('discountPercent').value = '';
                updateCart();
                showAlert('Cart cleared', 'success');
            }
        }

        // Handle discount input
        document.getElementById('discountPercent').addEventListener('input', function() {
            let value = parseFloat(this.value) || 0;
            if (value > 10) {
                this.value = 10;
                showAlert('Maximum discount is 10%', 'error');
            }
            updateCart();
        });

        // Confirm invoice
        function confirmInvoice() {
            if (cart.length === 0) {
                showAlert('No items in cart', 'error');
                return;
            }

            const discountPercent = parseFloat(document.getElementById('discountPercent').value) || 0;
            const subtotal = parseFloat(document.getElementById('subtotal').textContent);
            const discount = parseFloat(document.getElementById('discountAmount').textContent);
            const total = parseFloat(document.getElementById('total').textContent);
            
            // Calculate total cost and profit
            let totalCost = 0;
            cart.forEach(item => {
                totalCost += item.buyingprice * item.quantity;
            });
            const profit = total - totalCost;

            // Prepare summary
            const summaryDiv = document.getElementById('confirmSummary');
            summaryDiv.innerHTML = '';

            cart.forEach(item => {
                const itemTotal = item.sellingprice * item.quantity;
                const summaryItem = document.createElement('div');
                summaryItem.className = 'flex justify-between text-sm border-b pb-2 last:border-b-0';
                summaryItem.innerHTML = `
                    <span class="text-gray-800">${item.name} × ${item.quantity}</span>
                    <span class="font-bold text-gray-800">$${itemTotal.toFixed(2)}</span>
                `;
                summaryDiv.appendChild(summaryItem);
            });

            // Update confirmation totals
            document.getElementById('confirmSubtotal').textContent = subtotal.toFixed(2);
            document.getElementById('confirmDiscount').textContent = discount.toFixed(2);
            document.getElementById('confirmTotal').textContent = total.toFixed(2);

            currentInvoiceData = {
                items: JSON.parse(JSON.stringify(cart)),
                subtotal,
                discount,
                discountPercent,
                total,
                totalCost,
                profit
            };

            document.getElementById('confirmModal').classList.remove('hidden');
        }

        // Cancel confirmation
        function cancelConfirm() {
            document.getElementById('confirmModal').classList.add('hidden');
            currentInvoiceData = null;
        }

        // Generate invoice
        async function generateInvoice() {
            if (!currentInvoiceData) return;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const invoiceData = {
                    items: currentInvoiceData.items,
                    subtotal: currentInvoiceData.subtotal,
                    discount: currentInvoiceData.discount,
                    discountPercent: currentInvoiceData.discountPercent,
                    total: currentInvoiceData.total,
                    total_cost: currentInvoiceData.totalCost,
                    profit: currentInvoiceData.profit
                };

                const response = await fetch('/api/sells', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(invoiceData)
                });

                const result = await response.json();

                if (result.success) {
                    cancelConfirm();
                    document.getElementById('invoiceNumber').textContent = result.data.invoice_number || 'INV-0001';
                    document.getElementById('invoiceGeneratedModal').classList.remove('hidden');
                    cart = [];
                    document.getElementById('discountPercent').value = '';
                    updateCart();
                } else {
                    showAlert(result.message || 'Error generating invoice', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error generating invoice', 'error');
            }
        }

        // Close invoice generated modal
        function closeInvoiceModal() {
            document.getElementById('invoiceGeneratedModal').classList.add('hidden');
            currentInvoiceData = null;
        }

        // Print invoice
        function printInvoice() {
            window.print();
        }

        // Show alert
        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertClass = type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700';
            const alertIcon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';

            const alertHTML = `
                <div class="mb-4 p-4 rounded-lg ${alertClass} flex items-center">
                    <i class="${alertIcon} mr-3"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-xl">&times;</button>
                </div>
            `;

            alertContainer.insertAdjacentHTML('beforeend', alertHTML);

            setTimeout(() => {
                const alert = alertContainer.querySelector('.p-4');
                if (alert) alert.remove();
            }, 4000);
        }

        // Close modal when clicking outside
        document.getElementById('confirmModal').addEventListener('click', function(e) {
            if (e.target === this) {
                cancelConfirm();
            }
        });

        document.getElementById('invoiceGeneratedModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeInvoiceModal();
            }
        });
    </script>
</body>
</html>
