#!/bin/bash

# Seed sample categories and brands

echo "Seeding categories and brands..."

php artisan tinker --execute "
use App\Models\Category;
use App\Models\Brand;

// Create categories
Category::create(['name' => 'Electronics', 'description' => 'Electronic devices and gadgets']);
Category::create(['name' => 'Clothing', 'description' => 'Apparel and fashion items']);
Category::create(['name' => 'Books', 'description' => 'Books and reading materials']);
Category::create(['name' => 'Home & Garden', 'description' => 'Home and garden products']);
Category::create(['name' => 'Sports', 'description' => 'Sports equipment and accessories']);

// Create brands
Brand::create(['name' => 'Apple', 'description' => 'Apple Technology']);
Brand::create(['name' => 'Samsung', 'description' => 'Samsung Electronics']);
Brand::create(['name' => 'Sony', 'description' => 'Sony Corporation']);
Brand::create(['name' => 'Nike', 'description' => 'Nike Sports']);
Brand::create(['name' => 'Adidas', 'description' => 'Adidas Sports']);

echo 'Sample data created successfully!';
"
