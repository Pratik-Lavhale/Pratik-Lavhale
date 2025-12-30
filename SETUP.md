# Setup Guide - Apparel POS System

## Prerequisites

Ensure you have the following installed:
- **Docker** (version 20.10+)
- **Docker Compose** (version 2.0+)

Optional for local development without Docker:
- Node.js 18+
- PHP 8.2+
- MySQL 8.0+
- Composer

## Quick Start (Docker - Recommended)

### 1. Clone and Navigate
```bash
git clone <repository-url>
cd apparel-pos
```

### 2. Start All Services
```bash
docker-compose up -d
```

This command will:
- Pull necessary Docker images (MySQL 8.0, PHP 8.2, Node 20)
- Create containers for database, API, and frontend
- Initialize the database schema automatically
- Start all services

### 3. Wait for Services to Initialize
```bash
# Check service status
docker-compose ps

# Watch logs
docker-compose logs -f
```

Wait until you see:
- `apparel_pos_mysql` - healthy
- `apparel_pos_php` - running
- `apparel_pos_frontend` - Vite server running

### 4. Load Sample Data (Optional but Recommended)
```bash
docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/seeds/001_sample_data.sql
```

### 5. Access the Application

- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000
- **Health Check**: http://localhost:8000/api/v1/health

### 6. Login with Sample Credentials

- **Admin**: admin@store.com / password123
- **Manager**: manager@store.com / password123
- **Cashier**: cashier@store.com / password123

## Verification Steps

### Test the API
```bash
# Health check
curl http://localhost:8000/api/v1/health

# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@store.com","password":"password123"}'

# Get products (replace TOKEN with JWT from login response)
curl http://localhost:8000/api/v1/products?store_id=store-001 \
  -H "Authorization: Bearer TOKEN"
```

### Test the Frontend
1. Open http://localhost:3000
2. You should see the POS Checkout page
3. Toggle dark/light mode with the theme button
4. Navigate to Inventory (change URL to /inventory)
5. Navigate to Admin Dashboard (change URL to /admin)

### Test PWA Features
1. Open Chrome DevTools (F12)
2. Go to Application tab
3. Check "Service Workers" - should see registered worker
4. Check "IndexedDB" - should see apparel-pos-db
5. Check "Manifest" - should see app manifest

## Local Development (Without Docker)

### Frontend Setup

```bash
cd frontend

# Install dependencies
npm install

# Start dev server
npm run dev

# Frontend will run on http://localhost:3000
```

### Backend Setup

```bash
cd backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Edit .env with your database credentials
nano .env

# Start PHP built-in server
php -S localhost:8000
```

### Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE apparel_pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
mysql -u root -p apparel_pos < database/migrations/001_create_schema.sql

# Load sample data
mysql -u root -p apparel_pos < database/seeds/001_sample_data.sql
```

## Troubleshooting

### Port Already in Use

If you get port conflict errors:

```bash
# Change ports in docker-compose.yml
# For example, change "3000:3000" to "3001:3000"
# Then restart
docker-compose down
docker-compose up -d
```

### Database Connection Failed

```bash
# Check if MySQL is running
docker-compose ps

# Check MySQL logs
docker-compose logs mysql

# Restart MySQL
docker-compose restart mysql
```

### Frontend Not Loading

```bash
# Check frontend logs
docker-compose logs frontend

# Rebuild frontend container
docker-compose up -d --build frontend

# Or run locally
cd frontend
npm install
npm run dev
```

### API Returns 500 Error

```bash
# Check PHP logs
docker-compose logs php

# Check if database is accessible
docker exec -it apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos -e "SELECT COUNT(*) FROM users;"

# Restart PHP
docker-compose restart php
```

### Service Worker Not Registering

1. Service Workers only work on HTTPS or localhost
2. Check browser console for errors
3. Clear browser cache and reload
4. In production build: `npm run build && npm run preview`

### IndexedDB Not Working

1. Open DevTools → Application → Storage
2. Clear site data
3. Reload the page
4. Check Console for errors

## Stopping the Application

```bash
# Stop all containers
docker-compose down

# Stop and remove volumes (WARNING: deletes all data)
docker-compose down -v
```

## Updating the Application

```bash
# Pull latest changes
git pull

# Rebuild containers
docker-compose up -d --build

# Run new migrations (if any)
docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/migrations/xxx_new_migration.sql
```

## Production Deployment

### Environment Variables

**Backend (.env)**:
```env
APP_ENV=production
DB_HOST=your-production-db-host
DB_NAME=apparel_pos_prod
DB_USER=prod_user
DB_PASS=strong-password-here
JWT_SECRET=generate-random-secret-256-bits
CORS_ORIGIN=https://yourfrontend.com
```

**Frontend (.env)**:
```env
VITE_API_BASE_URL=https://api.yourstore.com
VITE_STORE_ID=your-store-id
```

### Build for Production

**Frontend**:
```bash
cd frontend
npm install
npm run build
# Deploy 'dist' folder to static hosting (Netlify, Vercel, S3+CloudFront)
```

**Backend**:
```bash
cd backend
composer install --no-dev --optimize-autoloader
# Deploy to PHP hosting (AWS EC2, DigitalOcean, shared hosting with PHP 8.2+)
```

**Database**:
```bash
# Export schema
mysqldump -u root -p --no-data apparel_pos > schema.sql

# Import on production
mysql -u prod_user -p apparel_pos_prod < schema.sql
```

### Production Checklist

- [ ] Change all default passwords
- [ ] Set strong JWT_SECRET
- [ ] Enable HTTPS
- [ ] Configure CORS properly
- [ ] Set up database backups
- [ ] Configure error logging
- [ ] Set up monitoring (e.g., New Relic, Sentry)
- [ ] Test offline functionality
- [ ] Test background sync
- [ ] Perform load testing
- [ ] Set up CI/CD pipeline

## Performance Optimization

### Frontend
- Use production build (`npm run build`)
- Enable gzip compression on server
- Use CDN for static assets
- Implement lazy loading for routes
- Optimize images

### Backend
- Enable OPcache in PHP
- Use connection pooling
- Implement Redis caching
- Optimize database queries
- Use database read replicas for scaling

### Database
- Run `ANALYZE TABLE` regularly
- Monitor slow query log
- Add indexes based on query patterns
- Consider partitioning large tables
- Set up replication for high availability

## Security Best Practices

1. **Never commit .env files** (already in .gitignore)
2. **Use strong JWT secrets** (at least 256 bits)
3. **Implement rate limiting** in production
4. **Use HTTPS everywhere** in production
5. **Regular security updates** for dependencies
6. **Input validation** on both client and server
7. **SQL injection prevention** (using prepared statements)
8. **XSS protection** (React handles this by default)
9. **CSRF protection** for state-changing operations
10. **Regular database backups**

## Monitoring & Logs

### View Live Logs
```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f php
docker-compose logs -f frontend
docker-compose logs -f mysql
```

### Application Logs
- **Frontend**: Browser console (DevTools)
- **Backend**: docker-compose logs php
- **Database**: docker-compose logs mysql

## Support & Documentation

- **README.md**: Project overview and quick reference
- **ARCHITECTURE.md**: Detailed architecture documentation
- **API_STRUCTURE.md**: Complete API reference
- **This file (SETUP.md)**: Setup and troubleshooting guide

For issues: Open a GitHub issue or contact support@example.com

---

**Happy coding! 🚀**
