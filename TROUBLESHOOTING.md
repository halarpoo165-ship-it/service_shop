# Product Management System - Troubleshooting Guide

## If you get "Error saving product" message:

### Step 1: Check Browser Console
Open your browser's Developer Tools (F12) and go to the Console tab. Look for error messages and copy them.

### Step 2: Check Laravel Logs
```bash
tail -50 storage/logs/laravel.log
```

### Step 3: Verify Database Connection
Make sure your `.env` file has correct database settings:
```
DB_CONNECTION=sqlite
# OR if using MySQL:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=serviceshop
# DB_USERNAME=root
# DB_PASSWORD=
```

### Step 4: Check if products table exists
```bash
php artisan tinker
# In tinker shell:
Schema::hasTable('products')  // should return true
DB::table('products')->get()   // should show products
```

### Step 5: Run migrations
```bash
php artisan migrate
# or if needed
php artisan migrate:refresh
```

### Step 6: Create storage link for images
```bash
php artisan storage:link
```

### Step 7: Check file permissions
```bash
chmod -R 777 storage/app
chmod -R 777 storage/logs
```

### Step 8: Clear cache
```bash
php artisan config:cache
php artisan cache:clear
php artisan route:cache
```

## Common Issues:

### ❌ "Validation error" - Missing required fields
**Solution:** Make sure all required fields are filled:
- Product Name (required)
- Category (required)
- Buying Price (required)
- Selling Price (required)
- Stock (required)

### ❌ Image upload fails
**Solution:** 
- Check image size (max 2MB)
- Check image format (JPEG, PNG, JPG, GIF)
- Run: `php artisan storage:link`

### ❌ CSRF token error
**Solution:**
- Clear browser cache and cookies
- The CSRF token is automatically included from the meta tag

### ❌ "Cannot read property of null" in browser console
**Solution:**
- Press F5 to refresh the page
- Clear browser cache
- Restart Laravel development server

## Quick Test Commands:

```bash
# Test API endpoint - get all products
curl http://localhost:8000/api/products

# Test creating a product
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","category":"Test","buyingprice":10,"sellingprice":20,"stock":5}'

# Check Laravel is running
ps aux | grep "php artisan serve"

# View recent logs
tail -f storage/logs/laravel.log
```

## If nothing works:

1. **Stop the server** (if running)
2. **Fresh migration:**
   ```bash
   php artisan migrate:refresh --seed
   ```
3. **Clear all caches:**
   ```bash
   php artisan optimize:clear
   ```
4. **Restart server:**
   ```bash
   php artisan serve
   ```
5. **Visit:** http://localhost:8000/products

---

**Need help?** Check the Laravel logs with: `tail -50 storage/logs/laravel.log`
