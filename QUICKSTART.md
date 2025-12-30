# Quick Start Guide - 5 Minutes to Running App

## Prerequisites
- Docker installed and running
- Internet connection (for initial image download)

## Steps

### 1. Start Everything (One Command)
```bash
docker-compose up -d
```

**Wait 30 seconds** for services to initialize.

### 2. Load Sample Data
```bash
docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/seeds/001_sample_data.sql
```

### 3. Open Your Browser
- Frontend: **http://localhost:3000**
- API: **http://localhost:8000/api/v1/health**

### 4. Login
Use any of these credentials:
- **admin@store.com** / password123
- **manager@store.com** / password123
- **cashier@store.com** / password123

## What You'll See

### Main POS Page (Checkout)
- Barcode scanner button (placeholder)
- Empty cart
- Theme toggle (🌙/☀️)
- Dark/Light mode switching

### Inventory Page
Navigate to: http://localhost:3000/inventory
- Product list with variants
- Search functionality
- Stock quantities

### Admin Dashboard
Navigate to: http://localhost:3000/admin
- Sales statistics
- Product count
- Low stock alerts
- Quick action buttons

## Test the API

```bash
# Health check
curl http://localhost:8000/api/v1/health

# Login and get token
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@store.com","password":"password123"}'

# Copy the token from response, then:
curl http://localhost:8000/api/v1/products?store_id=store-001 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Verify PWA Features

1. Open Chrome DevTools (F12)
2. Go to **Application** tab
3. Check **Service Workers** - should see registered
4. Check **IndexedDB** - should see `apparel-pos-db`
5. Check **Manifest** - should see app info

## Common Commands

```bash
# View logs
docker-compose logs -f

# Stop everything
docker-compose down

# Restart a service
docker-compose restart php

# Access MySQL directly
docker exec -it apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos
```

## Troubleshooting

**Services not starting?**
```bash
docker-compose ps  # Check status
docker-compose logs  # Check errors
```

**Port already in use?**
- Edit `docker-compose.yml`
- Change port mappings (e.g., `3001:3000` instead of `3000:3000`)

**Frontend not loading?**
- Wait 30 more seconds (npm install takes time)
- Check logs: `docker-compose logs frontend`

## Next Steps

1. **Read the Docs**
   - `README.md` - Full overview
   - `ARCHITECTURE.md` - Design decisions
   - `API_STRUCTURE.md` - API reference
   - `SETUP.md` - Detailed setup guide

2. **Start Coding**
   - Frontend: `cd frontend && npm install && npm run dev`
   - Backend: `cd backend && composer install`

3. **Customize**
   - Add PWA icons to `frontend/public/`
   - Modify color scheme in `frontend/src/styles/`
   - Add business logic in controllers

## File Structure at a Glance

```
/
├── frontend/          # React + TypeScript + PWA
├── backend/           # PHP 8.2 REST API
├── database/          # MySQL schemas & seeds
├── docs/              # Detailed documentation
├── docker-compose.yml # One-command setup
└── README.md          # You are here
```

## Support

- Issues? Check `SETUP.md` troubleshooting section
- Questions? See `ARCHITECTURE.md` for design rationale
- API help? Read `API_STRUCTURE.md`

---

**Total time**: ~2 minutes ⚡
**Lines of code**: ~3,000+ 📝
**Ready for**: Development, testing, customization 🚀
