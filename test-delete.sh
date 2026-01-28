#!/bin/bash

# Test delete product endpoint
echo "Testing Product Deletion API..."

# First get the CSRF token from the page
TOKEN=$(curl -s http://localhost:8000/products | grep 'csrf-token' | sed 's/.*content="//' | sed 's/".*//')

echo "CSRF Token: $TOKEN"
echo ""

# Test deleting product with ID 1 (adjust if needed)
echo "Attempting to delete product with ID 1..."
curl -X DELETE http://localhost:8000/api/products/1 \
  -H "X-CSRF-TOKEN: $TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -b "XSRF-TOKEN=$TOKEN" \
  -v

echo ""
echo "Delete test complete"
