<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Products - Service Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-cube text-blue-600 mr-2"></i>Service Shop
                </h1>
                <div class="text-gray-600">
                    <span class="font-semibold">Products Management</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Products Inventory</h2>
                <p class="text-gray-600 mt-2">Manage your products efficiently</p>
            </div>
            <div class="flex gap-3">
                <button onclick="openCategoryModal()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
                    <i class="fas fa-tag mr-2"></i>Manage Categories
                </button>
                <button onclick="openBrandModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
                    <i class="fas fa-trademark mr-2"></i>Manage Brands
                </button>
                <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
                    <i class="fas fa-plus mr-2"></i>Add Product
                </button>
            </div>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <!-- Filter Section -->
        <div class="bg-white rounded-lg shadow-lg p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Filter by Category</label>
                    <select id="filterCategory" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="applyFilters()">
                        <option value="">All Categories</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Filter by Brand</label>
                    <select id="filterBrand" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="applyFilters()">
                        <option value="">All Brands</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Search Products</label>
                    <input type="text" id="searchProduct" placeholder="Search by name or description..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onkeyup="applyFilters()">
                </div>
            </div>
        </div>

        <!-- Products Section -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Table View -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Image</th>
                            <th class="px-6 py-4 text-left font-semibold">ID</th>
                            <th class="px-6 py-4 text-left font-semibold">Product Name</th>
                            <th class="px-6 py-4 text-left font-semibold">Category</th>
                            <th class="px-6 py-4 text-left font-semibold">Brand</th>
                            <th class="px-6 py-4 text-left font-semibold">Price</th>
                            <th class="px-6 py-4 text-left font-semibold">Stock</th>
                            <th class="px-6 py-4 text-center font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody" class="divide-y divide-gray-200">
                        <!-- Products will be loaded here -->
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden text-center py-12 px-4">
                <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-600 text-lg">No products found</p>
                <p class="text-gray-500 mt-2">Start by adding your first product</p>
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
                <h3 id="modalTitle" class="text-2xl font-bold">Add New Product</h3>
            </div>
            <form id="productForm" class="p-6 space-y-3 max-h-96 overflow-y-auto" onsubmit="submitProductForm(event)">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Product Name *</label>
                    <input type="text" id="productName" placeholder="Enter product name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Category *</label>
                    <select id="productCategory" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select a category</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Brand</label>
                    <select id="productBrand" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select a brand</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Description</label>
                    <textarea id="productDescription" placeholder="Enter product description" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none" rows="2"></textarea>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Buying Price *</label>
                    <input type="number" id="productBuyingPrice" placeholder="0.00" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Selling Price *</label>
                    <input type="number" id="productPrice" placeholder="0.00" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Stock *</label>
                    <input type="number" id="productStock" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Image</label>
                    <div class="relative">
                        <input type="file" id="productImage" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div id="imagePreview" class="mt-3 hidden">
                            <img id="previewImg" src="" alt="Preview" class="h-32 w-32 object-cover rounded-lg border border-gray-300">
                        </div>
                    </div>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeAddModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                        Cancel
                    </button>
                    <button type="submit" id="submitBtn" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Manage Categories Modal -->
    <div id="categoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4 max-h-96 overflow-y-auto">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white p-6 sticky top-0">
                <h3 class="text-2xl font-bold">Manage Categories</h3>
            </div>
            <div class="p-6">
                <!-- Add Category Form -->
                <form id="categoryForm" class="mb-6 space-y-3" onsubmit="submitCategoryForm(event)">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Category Name *</label>
                        <input type="text" id="categoryName" placeholder="Enter category name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Description</label>
                        <textarea id="categoryDescription" placeholder="Enter category description" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 resize-none" rows="2"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-plus mr-2"></i>Add Category
                    </button>
                </form>

                <!-- Categories List -->
                <div id="categoriesList" class="space-y-2 max-h-40 overflow-y-auto">
                    <!-- Categories will be loaded here -->
                </div>

                <!-- Close Button -->
                <button onclick="closeCategoryModal()" class="w-full mt-4 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Manage Brands Modal -->
    <div id="brandModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4 max-h-96 overflow-y-auto">
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white p-6 sticky top-0">
                <h3 class="text-2xl font-bold">Manage Brands</h3>
            </div>
            <div class="p-6">
                <!-- Add Brand Form -->
                <form id="brandForm" class="mb-6 space-y-3" onsubmit="submitBrandForm(event)">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Brand Name *</label>
                        <input type="text" id="brandName" placeholder="Enter brand name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Description</label>
                        <textarea id="brandDescription" placeholder="Enter brand description" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none" rows="2"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-plus mr-2"></i>Add Brand
                    </button>
                </form>

                <!-- Brands List -->
                <div id="brandsList" class="space-y-2 max-h-40 overflow-y-auto">
                    <!-- Brands will be loaded here -->
                </div>

                <!-- Close Button -->
                <button onclick="closeBrandModal()" class="w-full mt-4 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl max-w-sm w-full mx-4">
            <div class="p-6">
                <div class="text-center mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-5xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">Confirm Delete</h3>
                <p class="text-gray-600 mb-6 text-center">Are you sure you want to delete this product? This action cannot be undone.</p>
                <div class="flex gap-3">
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition">
                        Cancel
                    </button>
                    <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteProductId = null;
        let editingProductId = null;
        let allProducts = [];

        // Load products when page loads
        window.addEventListener('load', () => {
            loadCategories();
            loadBrands();
            loadProducts();
        });

        // Load categories
        async function loadCategories() {
            try {
                const response = await fetch('/api/categories');
                const result = await response.json();

                if (result.success) {
                    const categorySelect = document.getElementById('productCategory');
                    const filterSelect = document.getElementById('filterCategory');
                    
                    // Clear existing options except the first one
                    categorySelect.innerHTML = '<option value="">Select a category</option>';
                    filterSelect.innerHTML = '<option value="">All Categories</option>';
                    
                    result.data.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.name;
                        categorySelect.appendChild(option);
                        
                        const filterOption = document.createElement('option');
                        filterOption.value = category.id;
                        filterOption.textContent = category.name;
                        filterSelect.appendChild(filterOption);
                    });
                }
            } catch (error) {
                console.error('Error loading categories:', error);
            }
        }

        // Load brands
        async function loadBrands() {
            try {
                const response = await fetch('/api/brands');
                const result = await response.json();

                if (result.success) {
                    const brandSelect = document.getElementById('productBrand');
                    const filterSelect = document.getElementById('filterBrand');
                    
                    // Clear existing options except the first one
                    brandSelect.innerHTML = '<option value="">Select a brand</option>';
                    filterSelect.innerHTML = '<option value="">All Brands</option>';
                    
                    result.data.forEach(brand => {
                        const option = document.createElement('option');
                        option.value = brand.id;
                        option.textContent = brand.name;
                        brandSelect.appendChild(option);
                        
                        const filterOption = document.createElement('option');
                        filterOption.value = brand.id;
                        filterOption.textContent = brand.name;
                        filterSelect.appendChild(filterOption);
                    });
                }
            } catch (error) {
                console.error('Error loading brands:', error);
            }
        }

        // Open category management modal
        async function openCategoryModal() {
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryModal').classList.remove('hidden');
            await loadCategoryList();
        }

        // Close category modal
        function closeCategoryModal() {
            document.getElementById('categoryModal').classList.add('hidden');
            document.getElementById('categoryForm').reset();
        }

        // Load and display category list
        async function loadCategoryList() {
            try {
                const response = await fetch('/api/categories');
                const result = await response.json();

                const categoriesList = document.getElementById('categoriesList');
                categoriesList.innerHTML = '';

                if (result.success && result.data.length > 0) {
                    result.data.forEach(category => {
                        const categoryItem = document.createElement('div');
                        categoryItem.className = 'bg-purple-50 p-3 rounded-lg flex justify-between items-center border border-purple-200';
                        categoryItem.innerHTML = `
                            <div>
                                <p class="font-semibold text-gray-800">${category.name}</p>
                                <p class="text-sm text-gray-600">${category.description || 'No description'}</p>
                            </div>
                            <button onclick="deleteCategory(${category.id})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        categoriesList.appendChild(categoryItem);
                    });
                } else {
                    categoriesList.innerHTML = '<p class="text-gray-500 text-center py-4">No categories yet</p>';
                }
            } catch (error) {
                console.error('Error loading categories:', error);
            }
        }

        // Submit category form
        async function submitCategoryForm(event) {
            event.preventDefault();

            const formData = new FormData();
            formData.append('name', document.getElementById('categoryName').value);
            formData.append('description', document.getElementById('categoryDescription').value);

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch('/api/categories', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    document.getElementById('categoryForm').reset();
                    loadCategoryList();
                    loadCategories();
                } else {
                    showAlert(result.message || 'Error adding category', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error adding category', 'error');
            }
        }

        // Delete category
        async function deleteCategory(id) {
            if (!confirm('Are you sure you want to delete this category?')) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch(`/api/categories/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    loadCategoryList();
                    loadCategories();
                } else {
                    showAlert(result.message || 'Error deleting category', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error deleting category', 'error');
            }
        }

        // Open brand management modal
        async function openBrandModal() {
            document.getElementById('brandForm').reset();
            document.getElementById('brandModal').classList.remove('hidden');
            await loadBrandList();
        }

        // Close brand modal
        function closeBrandModal() {
            document.getElementById('brandModal').classList.add('hidden');
            document.getElementById('brandForm').reset();
        }

        // Load and display brand list
        async function loadBrandList() {
            try {
                const response = await fetch('/api/brands');
                const result = await response.json();

                const brandsList = document.getElementById('brandsList');
                brandsList.innerHTML = '';

                if (result.success && result.data.length > 0) {
                    result.data.forEach(brand => {
                        const brandItem = document.createElement('div');
                        brandItem.className = 'bg-indigo-50 p-3 rounded-lg flex justify-between items-center border border-indigo-200';
                        brandItem.innerHTML = `
                            <div>
                                <p class="font-semibold text-gray-800">${brand.name}</p>
                                <p class="text-sm text-gray-600">${brand.description || 'No description'}</p>
                            </div>
                            <button onclick="deleteBrand(${brand.id})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        brandsList.appendChild(brandItem);
                    });
                } else {
                    brandsList.innerHTML = '<p class="text-gray-500 text-center py-4">No brands yet</p>';
                }
            } catch (error) {
                console.error('Error loading brands:', error);
            }
        }

        // Submit brand form
        async function submitBrandForm(event) {
            event.preventDefault();

            const formData = new FormData();
            formData.append('name', document.getElementById('brandName').value);
            formData.append('description', document.getElementById('brandDescription').value);

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch('/api/brands', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    document.getElementById('brandForm').reset();
                    loadBrandList();
                    loadBrands();
                } else {
                    showAlert(result.message || 'Error adding brand', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error adding brand', 'error');
            }
        }

        // Delete brand
        async function deleteBrand(id) {
            if (!confirm('Are you sure you want to delete this brand?')) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch(`/api/brands/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    loadBrandList();
                    loadBrands();
                } else {
                    showAlert(result.message || 'Error deleting brand', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error deleting brand', 'error');
            }
        }

        // Load products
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

        // Apply filters
        async function applyFilters() {
            try {
                const categoryId = document.getElementById('filterCategory').value;
                const brandId = document.getElementById('filterBrand').value;
                const search = document.getElementById('searchProduct').value;
                
                let url = '/api/products?';
                if (categoryId) url += `category_id=${categoryId}&`;
                if (brandId) url += `brand_id=${brandId}&`;
                if (search) url += `search=${encodeURIComponent(search)}&`;
                
                const response = await fetch(url);
                const result = await response.json();

                if (result.success) {
                    displayProducts(result.data);
                    if (result.data.length === 0) {
                        document.getElementById('emptyState').classList.remove('hidden');
                    } else {
                        document.getElementById('emptyState').classList.add('hidden');
                    }
                } else {
                    document.getElementById('productsTableBody').innerHTML = '';
                    document.getElementById('emptyState').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error applying filters:', error);
                showAlert('Error filtering products', 'error');
            }
        }

        // Display products in table
        function displayProducts(products) {
            const tableBody = document.getElementById('productsTableBody');
            const emptyState = document.getElementById('emptyState');
            
            tableBody.innerHTML = '';

            if (products.length === 0) {
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');

            products.forEach(product => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition';
                
                // Build image HTML
                let imageHtml = '';
                if (product.image) {
                    imageHtml = `<img src="/storage/${product.image}" alt="${product.name}" class="h-16 w-16 object-cover rounded-lg border border-gray-300">`;
                } else {
                    imageHtml = `<div class="h-16 w-16 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-300"><i class="fas fa-image text-gray-400"></i></div>`;
                }
                
                row.innerHTML = `
                    <td class="px-6 py-4">
                        ${imageHtml}
                    </td>
                    <td class="px-6 py-4 text-gray-800 font-medium">#${product.id}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-box text-blue-600"></i>
                            </div>
                            <span class="text-gray-800 font-medium">${product.name}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">${product.category?.name || '-'}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold">${product.brand?.name || '-'}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-green-600 font-bold">$${parseFloat(product.sellingprice).toFixed(2)}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">${product.stock}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <button onclick="openEditModal(${product.id})" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition text-sm font-medium">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="openDeleteModal(${product.id})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition text-sm font-medium">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Open modal for adding new product
        function openAddModal() {
            editingProductId = null;
            document.getElementById('modalTitle').textContent = 'Add New Product';
            document.getElementById('productForm').reset();
            document.getElementById('imagePreview').classList.add('hidden');
            document.getElementById('submitBtn').textContent = 'Save Product';
            document.getElementById('productModal').classList.remove('hidden');
        }

        // Open modal for editing product
        async function openEditModal(id) {
            try {
                editingProductId = id;
                const response = await fetch(`/api/products/${id}`);
                const result = await response.json();

                if (result.success) {
                    const product = result.data;
                    document.getElementById('modalTitle').textContent = 'Edit Product';
                    document.getElementById('productName').value = product.name;
                    document.getElementById('productCategory').value = product.category_id || '';
                    document.getElementById('productBrand').value = product.brand_id || '';
                    document.getElementById('productDescription').value = product.description || '';
                    document.getElementById('productBuyingPrice').value = product.buyingprice || '';
                    document.getElementById('productPrice').value = product.sellingprice;
                    document.getElementById('productStock').value = product.stock;
                    
                    // Show existing image if available
                    if (product.image) {
                        document.getElementById('previewImg').src = '/storage/' + product.image;
                        document.getElementById('imagePreview').classList.remove('hidden');
                    } else {
                        document.getElementById('imagePreview').classList.add('hidden');
                    }
                    
                    document.getElementById('submitBtn').textContent = 'Update Product';
                    document.getElementById('productModal').classList.remove('hidden');
                } else {
                    showAlert('Error loading product', 'error');
                }
            } catch (error) {
                console.error('Error loading product:', error);
                showAlert('Error loading product', 'error');
            }
        }

        // Preview image before upload
        document.getElementById('productImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('previewImg').src = event.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // Close modal
        function closeAddModal() {
            document.getElementById('productModal').classList.add('hidden');
            document.getElementById('productForm').reset();
            document.getElementById('imagePreview').classList.add('hidden');
            editingProductId = null;
        }

        // Submit product form
        async function submitProductForm(event) {
            event.preventDefault();

            const formData = new FormData();
            formData.append('name', document.getElementById('productName').value);
            formData.append('category_id', document.getElementById('productCategory').value);
            formData.append('brand_id', document.getElementById('productBrand').value || '');
            formData.append('description', document.getElementById('productDescription').value);
            formData.append('buyingprice', document.getElementById('productBuyingPrice').value);
            formData.append('sellingprice', document.getElementById('productPrice').value);
            formData.append('stock', document.getElementById('productStock').value);
            
            // Handle image file
            const imageFile = document.getElementById('productImage').files[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            try {
                let url = '/api/products';
                let method = 'POST';
                
                if (editingProductId) {
                    url = `/api/products/${editingProductId}`;
                    formData.append('_method', 'PUT');
                }

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    closeAddModal();
                    loadProducts();
                } else {
                    showAlert(result.message || 'Error saving product', 'error');
                    if (result.errors) {
                        console.error('Validation errors:', result.errors);
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error saving product. Check console for details.', 'error');
            }
        }

        // Open delete modal - FIXED FUNCTION NAME
        function openDeleteModal(id) {
            deleteProductId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            deleteProductId = null;
        }

        // Confirm delete
        async function confirmDelete() {
            if (!deleteProductId) {
                showAlert('No product selected for deletion', 'error');
                return;
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const response = await fetch(`/api/products/${deleteProductId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    closeDeleteModal();
                    loadProducts();
                } else {
                    showAlert(result.message || 'Error deleting product', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error deleting product. Check console for details.', 'error');
            }
        }

        // Show alert message
        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertClass = type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700';
            const alertIcon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';

            const alertHTML = `
                <div class="mb-4 p-4 rounded-lg ${alertClass} flex items-center alert-message">
                    <i class="${alertIcon} mr-3"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-xl hover:opacity-70">&times;</button>
                </div>
            `;

            alertContainer.insertAdjacentHTML('beforeend', alertHTML);

            // Auto-remove alert after 4 seconds
            setTimeout(() => {
                const alerts = alertContainer.querySelectorAll('.alert-message');
                if (alerts.length > 0) {
                    alerts[0].remove();
                }
            }, 4000);
        }

        // Close modals when clicking outside
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddModal();
            }
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCategoryModal();
            }
        });

        document.getElementById('brandModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBrandModal();
            }
        });
    </script>
</body>
</html>
