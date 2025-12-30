# Apparel POS System - Offline-First Point of Sale

A comprehensive offline-first Point of Sale system designed for apparel retail stores, featuring real-time inventory management, barcode scanning, and seamless synchronization.

## 🏗️ Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                     Frontend (React PWA)                    │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │   Checkout   │  │  Inventory   │  │    Admin     │     │
│  │     Page     │  │  Management  │  │  Dashboard   │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │            IndexedDB (Offline Storage)               │  │
│  └──────────────────────────────────────────────────────┘  │
│  ┌──────────────────────────────────────────────────────┐  │
│  │          Service Worker (Caching & Sync)             │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            ↕ HTTP/REST
┌─────────────────────────────────────────────────────────────┐
│                   Backend (PHP 8.2 API)                     │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │     Auth     │  │   Products   │  │    Sales     │     │
│  │  Controller  │  │  Controller  │  │  Controller  │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │  Inventory   │  │  Customers   │  │    Users     │     │
│  │  Controller  │  │  Controller  │  │  Controller  │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │          JWT Authentication Middleware               │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            ↕ MySQL
┌─────────────────────────────────────────────────────────────┐
│                   Database (MySQL 8.0)                      │
│  • users          • products       • sales                  │
│  • stores         • product_variants                        │
│  • inventory      • sale_items                              │
│  • customers      • inventory_adjustments                   │
│  • roles          • sync_logs                               │
└─────────────────────────────────────────────────────────────┘
```

## 🚀 Quick Start

### Prerequisites

- Docker & Docker Compose
- Node.js 18+ (optional, for local frontend development)
- PHP 8.2+ (optional, for local backend development)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd apparel-pos
   ```

2. **Start all services with Docker**
   ```bash
   docker-compose up -d
   ```

   This will start:
   - MySQL database on port 3306
   - PHP API server on port 8000
   - React frontend on port 3000

3. **Initialize the database**
   
   The database schema is automatically initialized on first run via the migration files in `/docker-entrypoint-initdb.d`.

4. **Load sample data (optional)**
   ```bash
   docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/seeds/001_sample_data.sql
   ```

5. **Access the application**
   - Frontend: http://localhost:3000
   - Backend API: http://localhost:8000
   - Health Check: http://localhost:8000/api/v1/health

### Default Credentials

Sample users (password: `password123`):
- **Admin**: admin@store.com
- **Manager**: manager@store.com
- **Cashier**: cashier@store.com

## 📁 Project Structure

```
/
├── frontend/              # React PWA application
│   ├── src/
│   │   ├── components/    # UI components
│   │   ├── pages/         # Page components
│   │   ├── services/      # API & DB services
│   │   ├── store/         # State management (Zustand)
│   │   ├── hooks/         # Custom React hooks
│   │   ├── utils/         # Utility functions
│   │   ├── types/         # TypeScript types
│   │   └── styles/        # CSS stylesheets
│   ├── public/            # Static assets
│   └── package.json
│
├── backend/               # PHP REST API
│   ├── api/v1/           # API version endpoints
│   ├── controllers/       # Request handlers
│   ├── models/            # Data models
│   ├── services/          # Business logic
│   ├── middleware/        # Request middleware
│   ├── utils/             # Helper functions
│   ├── config/            # Configuration files
│   └── composer.json
│
├── database/              # Database files
│   ├── migrations/        # Schema migrations
│   └── seeds/             # Sample data
│
├── docs/                  # Documentation
│   ├── ARCHITECTURE.md
│   └── API_STRUCTURE.md
│
└── docker-compose.yml     # Docker services configuration
```

## 🎯 Key Features

### Frontend (PWA)
- ✅ Offline-first architecture with IndexedDB
- ✅ Service Worker for caching and background sync
- ✅ Progressive Web App (installable)
- ✅ Dark/Light theme support
- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Barcode scanning capabilities (libraries integrated)
- ✅ Real-time cart management
- ✅ Inventory search and filtering

### Backend (API)
- ✅ RESTful API design
- ✅ JWT-based authentication
- ✅ Role-based access control
- ✅ CORS support
- ✅ Request validation
- ✅ Standardized error handling
- ✅ Database connection pooling

### Database
- ✅ Normalized schema design
- ✅ Foreign key constraints
- ✅ Optimized indexes
- ✅ Audit trail support
- ✅ Multi-store support
- ✅ Sync tracking

## 🔧 Technology Stack

### Frontend
- **Framework**: React 18
- **Build Tool**: Vite
- **Language**: TypeScript
- **State Management**: Zustand
- **Routing**: React Router v6
- **Offline Storage**: IndexedDB (via idb)
- **PWA**: vite-plugin-pwa, Workbox
- **Barcode Scanning**: Quagga, html5-qrcode

### Backend
- **Language**: PHP 8.2
- **Architecture**: MVC (no framework)
- **Authentication**: JWT
- **Database Driver**: MySQLi
- **Environment Config**: vlucas/phpdotenv

### Database
- **Engine**: MySQL 8.0
- **Charset**: utf8mb4

### DevOps
- **Containerization**: Docker & Docker Compose
- **Services**: MySQL, PHP-FPM, Node.js

## 🛣️ API Endpoints

### Authentication
- `POST /api/v1/auth/login` - User login
- `POST /api/v1/auth/register` - User registration
- `POST /api/v1/auth/refresh` - Refresh token
- `POST /api/v1/auth/logout` - Logout

### Products
- `GET /api/v1/products` - List all products
- `GET /api/v1/products/{id}` - Get product details
- `POST /api/v1/products` - Create product
- `PUT /api/v1/products/{id}` - Update product
- `DELETE /api/v1/products/{id}` - Delete product

### Sales
- `GET /api/v1/sales` - List all sales
- `GET /api/v1/sales/{id}` - Get sale details
- `POST /api/v1/sales` - Create sale

### Inventory
- `GET /api/v1/inventory` - List inventory
- `GET /api/v1/inventory/{id}` - Get inventory item
- `PUT /api/v1/inventory/{id}` - Update inventory
- `POST /api/v1/inventory/adjust` - Adjust inventory

### Customers
- `GET /api/v1/customers` - List customers
- `GET /api/v1/customers/{id}` - Get customer
- `POST /api/v1/customers` - Create customer
- `PUT /api/v1/customers/{id}` - Update customer
- `DELETE /api/v1/customers/{id}` - Delete customer

### Users
- `GET /api/v1/users` - List users
- `GET /api/v1/users/{id}` - Get user
- `POST /api/v1/users` - Create user
- `PUT /api/v1/users/{id}` - Update user
- `DELETE /api/v1/users/{id}` - Delete user

### Health
- `GET /api/v1/health` - API health check

## 🔐 Environment Variables

### Backend (.env)
```env
APP_ENV=development
DB_HOST=mysql
DB_PORT=3306
DB_NAME=apparel_pos
DB_USER=pos_user
DB_PASS=pos_password
JWT_SECRET=your-secret-key-here
JWT_EXPIRY=86400
CORS_ORIGIN=http://localhost:3000
TIMEZONE=UTC
```

### Frontend (.env)
```env
VITE_API_BASE_URL=http://localhost:8000
VITE_STORE_ID=store-1
```

## 📊 Database Schema

### Core Tables
- **users**: System users with authentication
- **stores**: Physical store locations
- **products**: Product catalog
- **product_variants**: Product variations (size, color)
- **inventory**: Stock levels per variant/store
- **sales**: Completed transactions
- **sale_items**: Line items in sales
- **customers**: Customer records
- **inventory_adjustments**: Inventory change audit trail
- **sync_logs**: Offline sync tracking
- **roles**: Role-based permissions

See [database/migrations/001_create_schema.sql](database/migrations/001_create_schema.sql) for complete schema.

## 🧪 Development

### Frontend Development
```bash
cd frontend
npm install
npm run dev
```

### Backend Development
```bash
cd backend
composer install
php -S localhost:8000
```

### Database Management
```bash
# Connect to MySQL
docker exec -it apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos

# Run migrations
docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/migrations/001_create_schema.sql

# Load sample data
docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/seeds/001_sample_data.sql
```

## 📖 Additional Documentation

- [Architecture Details](docs/ARCHITECTURE.md)
- [API Structure](docs/API_STRUCTURE.md)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

## 📝 License

MIT License - see LICENSE file for details

## 🆘 Support

For issues and questions:
- Open an issue on GitHub
- Contact: support@example.com

---

**Built with ❤️ for modern retail**
