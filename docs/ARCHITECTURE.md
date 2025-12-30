# Architecture Documentation

## System Overview

The Apparel POS system is built as an **offline-first Progressive Web Application** with a three-tier architecture:

1. **Presentation Layer**: React PWA
2. **Application Layer**: PHP REST API
3. **Data Layer**: MySQL Database

## Design Principles

### 1. Offline-First Architecture

**Problem**: Retail stores often face unreliable internet connectivity, but operations cannot stop.

**Solution**: 
- All data is stored locally in IndexedDB
- Operations work seamlessly offline
- Background sync queues changes when offline
- Automatic synchronization when connection is restored

**Implementation**:
```
User Action → IndexedDB (immediate) → Sync Queue → Background Sync → Server API
```

### 2. Progressive Web App (PWA)

**Why PWA?**
- Installable on any device (mobile, tablet, desktop)
- Works offline with Service Workers
- Fast loading with caching strategies
- No app store distribution needed
- Automatic updates

**Key Components**:
- **Service Worker**: Caches assets and API responses
- **Web App Manifest**: Defines installation behavior
- **IndexedDB**: Persistent offline storage
- **Background Sync**: Synchronizes when online

### 3. State Management

**Chosen Solution**: Zustand

**Rationale**:
- Lightweight (less than 1KB)
- Simple API with hooks
- Built-in persistence
- No boilerplate
- TypeScript support

**Alternative Considered**: Redux (rejected due to complexity overhead)

### 4. Backend Architecture

**Approach**: Pure PHP with MVC pattern (no framework)

**Why No Framework?**
- Simplicity for small team
- Direct control over all components
- Lower learning curve
- Faster execution (no framework overhead)
- Easy deployment

**Structure**:
```
Request → Router → Middleware → Controller → Service → Model → Database
```

### 5. Authentication & Security

**JWT (JSON Web Tokens)**:
- Stateless authentication
- No session storage on server
- Easily scalable
- Works well with offline-first approach

**Security Measures**:
- Password hashing with bcrypt
- CORS configuration
- Request validation
- SQL injection prevention (prepared statements)
- Role-based access control

## Data Flow

### Online Sale Flow

```
1. Scan barcode
2. Fetch product from IndexedDB
3. Add to cart (local state)
4. Complete sale
5. Save to IndexedDB
6. POST to API immediately
7. Update inventory locally and remotely
```

### Offline Sale Flow

```
1. Scan barcode
2. Fetch product from IndexedDB
3. Add to cart (local state)
4. Complete sale
5. Save to IndexedDB
6. Add to Sync Queue
7. Update inventory locally
8. When online: Background Sync → POST to API
```

## Database Design

### Normalization Strategy

**3rd Normal Form (3NF)** to:
- Eliminate redundancy
- Ensure data integrity
- Support multi-store operations
- Enable efficient queries

### Key Relationships

```
stores
  ↓ (1:N)
users, products, inventory

products
  ↓ (1:N)
product_variants
  ↓ (1:N)
inventory

sales
  ↓ (1:N)
sale_items
  → (N:1)
product_variants
```

### Indexing Strategy

**Indexes Created**:
- Primary keys on all tables
- Foreign keys for relationships
- SKU fields (frequent lookups)
- Email fields (authentication)
- Timestamps (reporting queries)
- Store IDs (multi-tenant filtering)

**Trade-off**: Slower writes for faster reads (acceptable for POS use case)

## Scalability Considerations

### Horizontal Scaling

**Multi-Store Support**:
- Each store has independent inventory
- Store ID in all major tables
- Centralized user management
- Store-specific data isolation

**Future Enhancements**:
- Add Redis for caching
- Implement message queue (RabbitMQ/SQS)
- Database read replicas
- CDN for static assets

### Performance Optimization

**Frontend**:
- Code splitting (React.lazy)
- Image lazy loading
- Service Worker caching
- Virtual scrolling for large lists

**Backend**:
- Database query optimization
- Index utilization
- Connection pooling
- Response caching

**Database**:
- Query optimization
- Proper indexing
- Regular ANALYZE TABLE
- Partitioning for large tables

## Technology Decisions

### React vs Vue vs Angular

**Chosen**: React

**Reasons**:
- Largest ecosystem
- Best PWA support (via plugins)
- Strong TypeScript support
- Component reusability
- Job market availability

### Vite vs Webpack vs Parcel

**Chosen**: Vite

**Reasons**:
- Lightning-fast HMR
- Native ES modules
- Simple configuration
- Built-in TypeScript support
- Excellent PWA plugin

### MySQL vs PostgreSQL vs MongoDB

**Chosen**: MySQL 8.0

**Reasons**:
- Proven reliability
- Excellent for relational data
- Strong ACID compliance
- Wide hosting support
- Team familiarity

### IndexedDB vs LocalStorage vs WebSQL

**Chosen**: IndexedDB

**Reasons**:
- Large storage capacity (>50MB)
- Indexed queries
- Transactional operations
- Async API (non-blocking)
- Better for structured data

## Security Architecture

### Authentication Flow

```
1. User submits credentials
2. API validates against database
3. API generates JWT with user info
4. Client stores JWT in localStorage
5. Client includes JWT in Authorization header
6. Middleware validates JWT on protected routes
```

### Data Protection

- **In Transit**: HTTPS (production)
- **At Rest**: Password hashing, encrypted sensitive fields
- **Access Control**: Role-based permissions
- **Audit Trail**: inventory_adjustments, sync_logs

## Monitoring & Logging

### Planned Implementation

**Frontend**:
- Error boundary for React errors
- Console logging (dev mode)
- Analytics integration (Google Analytics / Mixpanel)

**Backend**:
- Error logging to files
- API request logging
- Performance monitoring
- Database query logging

**Database**:
- Slow query log
- Error log
- General query log (dev only)

## Disaster Recovery

### Backup Strategy

**Database**:
- Daily automated backups
- Point-in-time recovery capability
- Backup retention: 30 days

**Application**:
- Version control (Git)
- Tagged releases
- Rollback capability

### Failure Scenarios

| Scenario | Impact | Mitigation |
|----------|--------|------------|
| Internet outage | Low | Offline-first design |
| Database failure | High | Automated backups, replicas |
| API server down | Medium | Client-side caching |
| Client device failure | Low | Data synced to server |

## Future Enhancements

### Phase 2 Features
- Real-time inventory sync (WebSockets)
- Receipt printing
- Customer loyalty program
- Advanced reporting dashboard
- Multi-currency support

### Phase 3 Features
- Mobile native apps (React Native)
- Biometric authentication
- AI-powered demand forecasting
- Integration with accounting software
- Supply chain management

## Performance Benchmarks

### Target Metrics

| Metric | Target | Rationale |
|--------|--------|-----------|
| Page Load | <2s | User retention |
| API Response | <200ms | Smooth UX |
| Offline Save | <100ms | Real-time feel |
| Sync Time | <5s | Quick recovery |
| Transaction Processing | <3s | Customer satisfaction |

## Conclusion

This architecture prioritizes **reliability, simplicity, and user experience** while maintaining flexibility for future growth. The offline-first approach ensures business continuity regardless of connectivity, while the clean separation of concerns enables independent scaling of each layer.
