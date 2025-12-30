#!/bin/bash

echo "=================================="
echo "Apparel POS System - Setup Tester"
echo "=================================="
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if Docker is running
echo "1. Checking Docker..."
if command -v docker &> /dev/null && docker ps &> /dev/null; then
    echo -e "${GREEN}✓ Docker is running${NC}"
else
    echo -e "${RED}✗ Docker is not running or not installed${NC}"
    exit 1
fi

# Check if docker-compose is available
echo "2. Checking Docker Compose..."
if command -v docker-compose &> /dev/null; then
    echo -e "${GREEN}✓ Docker Compose is available${NC}"
else
    echo -e "${RED}✗ Docker Compose is not installed${NC}"
    exit 1
fi

# Start services
echo ""
echo "3. Starting services..."
docker-compose up -d

# Wait for services
echo ""
echo "4. Waiting for services to be healthy..."
sleep 10

# Check MySQL
echo ""
echo "5. Testing MySQL connection..."
if docker exec apparel_pos_mysql mysqladmin ping -h localhost -upos_user -ppos_password --silent &> /dev/null; then
    echo -e "${GREEN}✓ MySQL is running${NC}"
else
    echo -e "${RED}✗ MySQL connection failed${NC}"
fi

# Check PHP
echo ""
echo "6. Testing PHP API..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/api/v1/health 2>/dev/null || echo "000")
if [ "$HTTP_CODE" = "200" ]; then
    echo -e "${GREEN}✓ PHP API is responding (HTTP $HTTP_CODE)${NC}"
else
    echo -e "${YELLOW}⚠ PHP API returned HTTP $HTTP_CODE (might still be starting)${NC}"
fi

# Check Frontend
echo ""
echo "7. Testing Frontend..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:3000 2>/dev/null || echo "000")
if [ "$HTTP_CODE" = "200" ]; then
    echo -e "${GREEN}✓ Frontend is responding (HTTP $HTTP_CODE)${NC}"
else
    echo -e "${YELLOW}⚠ Frontend returned HTTP $HTTP_CODE (might still be starting)${NC}"
fi

# Show logs
echo ""
echo "=================================="
echo "Setup complete! Services status:"
echo "=================================="
docker-compose ps

echo ""
echo "Access points:"
echo "  Frontend:  http://localhost:3000"
echo "  API:       http://localhost:8000"
echo "  Health:    http://localhost:8000/api/v1/health"
echo ""
echo "To load sample data:"
echo "  docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/seeds/001_sample_data.sql"
echo ""
echo "To view logs:"
echo "  docker-compose logs -f"
echo ""
echo "To stop services:"
echo "  docker-compose down"
