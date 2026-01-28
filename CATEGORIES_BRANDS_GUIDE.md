# Category & Brand Management Guide

## ✅ Features Implemented

### 1. **Category Management**
- Categories are stored in the `categories` table
- Each product must have a category
- Categories appear in dropdown when adding/editing products
- Filter products by category

### 2. **Brand Management**
- Brands are stored in the `brands` table
- Brands are optional for products
- Brands appear in dropdown when adding/editing products
- Filter products by brand

### 3. **Filtering & Search**
- **Filter by Category** - Dropdown to select a category
- **Filter by Brand** - Dropdown to select a brand
- **Search Products** - Search by product name or description
- All filters work together

## 🚀 How to Use

### **Step 1: Access Products Page**
```
http://localhost:8000/products
```

### **Step 2: Add a Product**
1. Click **"Add Product"** button
2. Fill in:
   - Product Name (required)
   - **Category** (required) - Select from dropdown
   - **Brand** (optional) - Select from dropdown
   - Description
   - Buying Price & Selling Price
   - Stock Quantity
   - Product Image
3. Click **"Save Product"**

### **Step 3: Filter Products**
Use the filter section at the top:
- **Filter by Category** - Shows only products in that category
- **Filter by Brand** - Shows only products of that brand
- **Search Products** - Find products by name or description
- Combine filters to narrow down results

### **Step 4: Edit Products**
1. Click **Edit** on any product
2. Update any field (including category and brand)
3. Click **"Update Product"**

### **Step 5: Delete Products**
1. Click **Delete** on any product
2. Confirm deletion

---

## 📊 Sample Data Included

The system comes with 5 sample categories:
- **Electronics** - Electronic devices and gadgets
- **Clothing** - Apparel and fashion items
- **Books** - Books and reading materials
- **Home & Garden** - Home and garden products
- **Sports** - Sports equipment and accessories

And 5 sample brands:
- **Apple** - Apple Technology
- **Samsung** - Samsung Electronics
- **Sony** - Sony Corporation
- **Nike** - Nike Sports
- **Adidas** - Adidas Sports

---

## 🔌 API Endpoints

### **Categories**
```bash
# Get all categories
GET /api/categories

# Response:
{
  "success": true,
  "data": [
    {"id": 1, "name": "Electronics", "description": "..."},
    {"id": 2, "name": "Clothing", "description": "..."}
  ]
}
```

### **Brands**
```bash
# Get all brands
GET /api/brands

# Response:
{
  "success": true,
  "data": [
    {"id": 1, "name": "Apple", "description": "..."},
    {"id": 2, "name": "Samsung", "description": "..."}
  ]
}
```

### **Products with Filtering**
```bash
# Get all products
GET /api/products

# Filter by category
GET /api/products?category_id=1

# Filter by brand
GET /api/products?brand_id=1

# Search products
GET /api/products?search=laptop

# Combine filters
GET /api/products?category_id=1&brand_id=2&search=laptop

# Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Product Name",
      "category_id": 1,
      "category": {"id": 1, "name": "Electronics"},
      "brand_id": 1,
      "brand": {"id": 1, "name": "Apple"},
      "sellingprice": 999.99,
      "stock": 50,
      "image": "products/..."
    }
  ]
}
```

### **Add Product**
```bash
POST /api/products

{
  "name": "Product Name",
  "category_id": 1,
  "brand_id": 2,
  "description": "Description",
  "buyingprice": 500.00,
  "sellingprice": 999.99,
  "stock": 50,
  "image": <file>
}
```

---

## 🗂️ Database Structure

### **categories table**
```
id          - Primary key
name        - Category name (unique)
description - Category description
timestamps  - Created & updated at
```

### **brands table**
```
id          - Primary key
name        - Brand name (unique)
description - Brand description
timestamps  - Created & updated at
```

### **products table**
```
id           - Primary key
name         - Product name
category_id  - Foreign key to categories (required)
brand_id     - Foreign key to brands (optional)
description  - Product description
buyingprice  - Cost price
sellingprice - Sale price
stock        - Quantity in stock
image        - Image path
timestamps   - Created & updated at
```

---

## 🔄 Relationships

- **Product** → **Category** (Many-to-One)
  - One category can have many products
  - Each product must belong to one category

- **Product** → **Brand** (Many-to-One)
  - One brand can have many products
  - A product can have zero or one brand

---

## 📝 Example Workflow

1. **Add Product with Category & Brand:**
   - Category: "Electronics"
   - Brand: "Apple"
   - Name: "iPhone 15"
   - Price: $999.99
   - Stock: 50

2. **Filter Products:**
   - Select Category: "Electronics"
   - View: Only electronics products
   
3. **Further Filter:**
   - Select Brand: "Apple"
   - View: Only Apple electronics

4. **Search:**
   - Type "iPhone"
   - View: Products with "iPhone" in name/description

---

## 🎯 What's New

✅ Categories dropdown in add/edit form
✅ Brands dropdown in add/edit form
✅ Category filter on products page
✅ Brand filter on products page
✅ Search by name/description
✅ Category names displayed in product table
✅ Brand names displayed in product table
✅ Foreign key relationships in database
✅ Sample categories & brands included

---

**Enjoy your enhanced product management system!** 🎉
