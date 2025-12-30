# API Structure Documentation

## Base URL

**Development**: `http://localhost:8000`
**Production**: `https://api.yourstore.com`

All endpoints are prefixed with `/api/v1`

## Response Format

### Success Response

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    // Response data
  }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field": "Validation error message"
  }
}
```

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 204 | No Content |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Internal Server Error |

## Authentication

### Header Format

```
Authorization: Bearer <JWT_TOKEN>
```

### Login

**POST** `/api/v1/auth/login`

**Request Body**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response**:
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "user": {
      "id": "user-001",
      "email": "user@example.com",
      "role": "cashier",
      "store_id": "store-001"
    }
  }
}
```

### Register

**POST** `/api/v1/auth/register`

**Request Body**:
```json
{
  "email": "newuser@example.com",
  "password": "password123",
  "role": "cashier",
  "store_id": "store-001"
}
```

**Response**: 201 Created

### Refresh Token

**POST** `/api/v1/auth/refresh`

**Headers**: `Authorization: Bearer <token>`

**Response**:
```json
{
  "success": true,
  "message": "Token refreshed",
  "data": {
    "token": "new-jwt-token"
  }
}
```

### Logout

**POST** `/api/v1/auth/logout`

**Headers**: `Authorization: Bearer <token>`

**Response**: 200 Success

---

## Products

### List Products

**GET** `/api/v1/products?store_id=store-001`

**Query Parameters**:
- `store_id` (optional): Filter by store

**Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": "prod-001",
      "sku": "TSHIRT-001",
      "name": "Basic T-Shirt",
      "category": "Shirts",
      "store_id": "store-001",
      "created_at": "2024-01-01 10:00:00",
      "variants": [
        {
          "id": "variant-001",
          "size": "M",
          "color": "White",
          "sku": "TSHIRT-001-M-WHITE"
        }
      ]
    }
  ]
}
```

### Get Product

**GET** `/api/v1/products/{id}`

**Response**: Single product object with variants

### Create Product

**POST** `/api/v1/products`

**Request Body**:
```json
{
  "sku": "SHIRT-002",
  "name": "Premium Shirt",
  "category": "Shirts",
  "store_id": "store-001",
  "variants": [
    {
      "size": "M",
      "color": "Blue",
      "sku": "SHIRT-002-M-BLUE"
    },
    {
      "size": "L",
      "color": "Blue",
      "sku": "SHIRT-002-L-BLUE"
    }
  ]
}
```

**Response**: 201 Created

### Update Product

**PUT** `/api/v1/products/{id}`

**Request Body**: Partial product data

**Response**: 200 Success

### Delete Product

**DELETE** `/api/v1/products/{id}`

**Response**: 200 Success

---

## Sales

### List Sales

**GET** `/api/v1/sales?store_id=store-001`

**Query Parameters**:
- `store_id` (optional): Filter by store

**Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": "sale-001",
      "store_id": "store-001",
      "user_id": "user-001",
      "total": 59.99,
      "tax": 5.99,
      "discount": 0,
      "payment_method": "cash",
      "created_at": "2024-01-15 14:30:00",
      "items": [
        {
          "id": "item-001",
          "variant_id": "variant-001",
          "quantity": 2,
          "price": 29.99,
          "discount": 0
        }
      ]
    }
  ]
}
```

### Get Sale

**GET** `/api/v1/sales/{id}`

**Response**: Single sale object with items

### Create Sale

**POST** `/api/v1/sales`

**Request Body**:
```json
{
  "store_id": "store-001",
  "user_id": "user-001",
  "total": 59.98,
  "tax": 5.98,
  "discount": 0,
  "payment_method": "credit_card",
  "items": [
    {
      "variant_id": "variant-001",
      "quantity": 2,
      "price": 29.99,
      "discount": 0
    }
  ]
}
```

**Response**: 201 Created

**Note**: Automatically updates inventory quantities

---

## Inventory

### List Inventory

**GET** `/api/v1/inventory?store_id=store-001`

**Query Parameters**:
- `store_id` (optional): Filter by store

**Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": "inv-001",
      "variant_id": "variant-001",
      "store_id": "store-001",
      "quantity": 25,
      "last_synced": "2024-01-15 12:00:00",
      "product_name": "Basic T-Shirt",
      "sku": "TSHIRT-001-M-WHITE",
      "size": "M",
      "color": "White"
    }
  ]
}
```

### Get Inventory Item

**GET** `/api/v1/inventory/{id}`

**Response**: Single inventory item

### Update Inventory

**PUT** `/api/v1/inventory/{id}`

**Request Body**:
```json
{
  "quantity": 30
}
```

**Response**: 200 Success

### Adjust Inventory

**POST** `/api/v1/inventory/adjust`

**Request Body**:
```json
{
  "variant_id": "variant-001",
  "store_id": "store-001",
  "adjustment": -5,
  "reason": "Damaged items",
  "user_id": "user-001"
}
```

**Response**: 200 Success

**Note**: Creates audit trail in `inventory_adjustments` table

---

## Customers

### List Customers

**GET** `/api/v1/customers?store_id=store-001`

**Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": "cust-001",
      "email": "customer@example.com",
      "phone": "555-0101",
      "name": "John Doe",
      "loyalty_points": 150,
      "store_id": "store-001",
      "created_at": "2023-12-01 09:00:00"
    }
  ]
}
```

### Get Customer

**GET** `/api/v1/customers/{id}`

**Response**: Single customer object

### Create Customer

**POST** `/api/v1/customers`

**Request Body**:
```json
{
  "name": "Jane Smith",
  "email": "jane@example.com",
  "phone": "555-0102",
  "store_id": "store-001"
}
```

**Response**: 201 Created

### Update Customer

**PUT** `/api/v1/customers/{id}`

**Request Body**: Partial customer data

**Response**: 200 Success

### Delete Customer

**DELETE** `/api/v1/customers/{id}`

**Response**: 200 Success

---

## Users

### List Users

**GET** `/api/v1/users`

**Response**:
```json
{
  "success": true,
  "data": [
    {
      "id": "user-001",
      "email": "cashier@store.com",
      "role": "cashier",
      "store_id": "store-001",
      "created_at": "2023-11-01 08:00:00"
    }
  ]
}
```

**Note**: Password hash is never returned

### Get User

**GET** `/api/v1/users/{id}`

**Response**: Single user object

### Create User

**POST** `/api/v1/users`

**Request Body**:
```json
{
  "email": "newuser@store.com",
  "password": "securepassword",
  "role": "cashier",
  "store_id": "store-001"
}
```

**Response**: 201 Created

### Update User

**PUT** `/api/v1/users/{id}`

**Request Body**:
```json
{
  "email": "updated@store.com",
  "password": "newpassword",
  "role": "manager"
}
```

**Response**: 200 Success

### Delete User

**DELETE** `/api/v1/users/{id}`

**Response**: 200 Success

---

## Health Check

### API Health

**GET** `/api/v1/health`

**Response**:
```json
{
  "success": true,
  "message": "API is running",
  "data": {
    "status": "operational",
    "timestamp": 1705329600,
    "database": "connected",
    "version": "1.0.0"
  }
}
```

---

## Error Handling

### Validation Errors (422)

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": "Email is required",
    "password": "Password must be at least 8 characters"
  }
}
```

### Authentication Errors (401)

```json
{
  "success": false,
  "message": "Unauthorized",
  "errors": []
}
```

### Not Found (404)

```json
{
  "success": false,
  "message": "Resource not found",
  "errors": []
}
```

### Server Error (500)

```json
{
  "success": false,
  "message": "Internal server error",
  "error": {
    "code": 500,
    "file": "/path/to/file.php",
    "line": 42
  }
}
```

---

## Rate Limiting

**Not implemented in v1**

Recommended for production:
- 100 requests per minute per IP
- 1000 requests per hour per user

---

## Versioning

Current version: **v1**

API versioning in URL: `/api/v1/...`

**Breaking changes will result in new version** (v2, v3, etc.)

---

## Pagination

**Not implemented in v1**

Recommended format for future:
```
GET /api/v1/products?page=1&limit=50

Response:
{
  "data": [...],
  "pagination": {
    "page": 1,
    "limit": 50,
    "total": 342,
    "pages": 7
  }
}
```

---

## CORS Configuration

**Development**: `*` (all origins)
**Production**: Specific origins only

**Allowed Methods**: GET, POST, PUT, DELETE, OPTIONS
**Allowed Headers**: Content-Type, Authorization

---

## Best Practices

1. **Always include Authorization header** for protected routes
2. **Validate all input** on client side before sending
3. **Handle errors gracefully** with user-friendly messages
4. **Use HTTPS** in production
5. **Implement retry logic** for failed requests
6. **Cache responses** where appropriate
7. **Log API errors** for debugging

---

## Testing

### Sample cURL Requests

**Login**:
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@store.com","password":"password123"}'
```

**Get Products**:
```bash
curl -X GET http://localhost:8000/api/v1/products?store_id=store-001 \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

**Create Sale**:
```bash
curl -X POST http://localhost:8000/api/v1/sales \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "store_id": "store-001",
    "user_id": "user-001",
    "total": 29.99,
    "tax": 2.99,
    "discount": 0,
    "payment_method": "cash",
    "items": [{
      "variant_id": "variant-001",
      "quantity": 1,
      "price": 29.99,
      "discount": 0
    }]
  }'
```

---

## Support

For API issues or questions:
- GitHub Issues: [repository-url]/issues
- Email: api-support@example.com
- Documentation: [repository-url]/docs
