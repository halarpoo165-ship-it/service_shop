#!/bin/bash

# Test script for Product API

echo "Testing Product API..."
echo ""

# Base URL - change if needed
BASE_URL="http://localhost:8000"

# Test 1: Get all products
echo "1. Fetching all products..."
curl -s -X GET "$BASE_URL/api/products" \
  -H "Accept: application/json" | jq '.' || echo "Error fetching products"

echo ""
echo "---"
echo ""

# Test 2: Create a product (without image)
echo "2. Creating a new product..."
curl -s -X POST "$BASE_URL/api/products" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test Product",
    "category": "Electronics",
    "brand": "Test Brand",
    "description": "This is a test product",
    "buyingprice": 50.00,
    "sellingprice": 99.99,
    "stock": 100
  }' | jq '.'

echo ""
echo "---"
echo ""
echo "API is ready! Visit $BASE_URL/products to test the UI"
