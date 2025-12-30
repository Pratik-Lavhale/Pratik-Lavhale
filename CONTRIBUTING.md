# Contributing to Apparel POS System

Thank you for your interest in contributing! This document provides guidelines and instructions for contributing to the project.

## Getting Started

### Prerequisites
- Docker & Docker Compose installed
- Node.js 18+ (for local frontend development)
- PHP 8.2+ (for local backend development)
- Git

### Setup Development Environment

1. **Fork and Clone**
   ```bash
   git clone https://github.com/your-username/apparel-pos.git
   cd apparel-pos
   ```

2. **Start Services**
   ```bash
   docker-compose up -d
   ```

3. **Load Sample Data**
   ```bash
   docker exec -i apparel_pos_mysql mysql -upos_user -ppos_password apparel_pos < database/seeds/001_sample_data.sql
   ```

## Development Workflow

### Branch Naming Convention

- `feature/` - New features (e.g., `feature/barcode-scanner`)
- `bugfix/` - Bug fixes (e.g., `bugfix/cart-calculation`)
- `hotfix/` - Critical production fixes
- `docs/` - Documentation updates
- `refactor/` - Code refactoring

### Commit Messages

Follow conventional commits:
```
type(scope): subject

body (optional)
footer (optional)
```

**Types**:
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation only
- `style`: Code style changes (formatting)
- `refactor`: Code refactoring
- `test`: Adding tests
- `chore`: Maintenance tasks

**Examples**:
```bash
git commit -m "feat(checkout): add barcode scanning integration"
git commit -m "fix(api): resolve JWT token expiration issue"
git commit -m "docs(readme): update setup instructions"
```

### Pull Request Process

1. **Create a Feature Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. **Make Your Changes**
   - Write clean, readable code
   - Follow existing code style
   - Add comments for complex logic
   - Update documentation if needed

3. **Test Your Changes**
   ```bash
   # Frontend
   cd frontend
   npm run build  # Ensure no build errors
   npm run lint   # Check for linting errors

   # Backend
   # Test API endpoints manually or with curl
   ```

4. **Commit Your Changes**
   ```bash
   git add .
   git commit -m "feat(scope): description"
   ```

5. **Push and Create PR**
   ```bash
   git push origin feature/your-feature-name
   ```
   Then create a Pull Request on GitHub.

## Code Style Guidelines

### Frontend (TypeScript/React)

**General**:
- Use functional components with hooks
- Use TypeScript for type safety
- Follow ESLint rules (already configured)
- Use meaningful variable names

**Example**:
```typescript
interface Product {
  id: string
  name: string
  price: number
}

export function ProductCard({ product }: { product: Product }) {
  const [quantity, setQuantity] = useState(0)
  
  const handleAddToCart = () => {
    // Implementation
  }
  
  return (
    <div className="product-card">
      {/* JSX */}
    </div>
  )
}
```

**Naming Conventions**:
- Components: PascalCase (e.g., `CheckoutPage`)
- Functions: camelCase (e.g., `handleSubmit`)
- Constants: UPPER_SNAKE_CASE (e.g., `API_BASE_URL`)
- Interfaces/Types: PascalCase (e.g., `ProductData`)

### Backend (PHP)

**General**:
- Follow PSR-12 coding standard
- Use type hints
- Use prepared statements for SQL
- Validate all inputs

**Example**:
```php
class ProductController extends BaseController {
    public function index(): void {
        $storeId = $_GET['store_id'] ?? null;
        
        $products = $this->db->fetchAll(
            "SELECT * FROM products WHERE store_id = ?",
            [$storeId]
        );
        
        Response::success($products);
    }
}
```

**Naming Conventions**:
- Classes: PascalCase (e.g., `ProductController`)
- Methods: camelCase (e.g., `createProduct`)
- Constants: UPPER_SNAKE_CASE (e.g., `JWT_SECRET`)
- Variables: camelCase (e.g., `$productData`)

### Database (SQL)

**General**:
- Use lowercase for keywords
- Use snake_case for table/column names
- Always add indexes for foreign keys
- Use VARCHAR(36) for UUIDs

**Example**:
```sql
CREATE TABLE products (
    id VARCHAR(36) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    store_id VARCHAR(36) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_store_id (store_id),
    FOREIGN KEY (store_id) REFERENCES stores(id)
) ENGINE=InnoDB;
```

## Testing Guidelines

### Manual Testing Checklist

Before submitting a PR, test:
- [ ] Feature works in Chrome
- [ ] Feature works in Firefox
- [ ] Feature works on mobile viewport
- [ ] No console errors
- [ ] API returns expected responses
- [ ] Database changes are correct
- [ ] Offline functionality works (if applicable)

### API Testing

Use curl or Postman:
```bash
# Example: Test product creation
curl -X POST http://localhost:8000/api/v1/products \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "sku": "TEST-001",
    "name": "Test Product",
    "category": "Test",
    "store_id": "store-001"
  }'
```

## Documentation

### When to Update Documentation

Update docs when you:
- Add a new API endpoint
- Add a new feature
- Change configuration
- Add environment variables
- Modify the database schema

### Where to Update

- **README.md**: High-level changes
- **API_STRUCTURE.md**: New/modified endpoints
- **ARCHITECTURE.md**: Design decisions
- **SETUP.md**: Setup/installation changes

## Common Tasks

### Adding a New API Endpoint

1. Add route in `backend/config/routes.php`
2. Add method in controller
3. Test with curl/Postman
4. Document in `API_STRUCTURE.md`

### Adding a New Frontend Page

1. Create component in `frontend/src/pages/`
2. Add route in `App.tsx`
3. Add navigation link if needed
4. Test routing and responsiveness

### Adding a Database Table

1. Create migration in `database/migrations/`
2. Run migration
3. Update sample data if needed
4. Document in README

### Adding a New Component

1. Create in `frontend/src/components/`
2. Export from component directory
3. Use TypeScript interfaces
4. Add CSS in `styles/` if needed

## Reporting Issues

### Bug Reports

Include:
- Clear title and description
- Steps to reproduce
- Expected vs actual behavior
- Environment (OS, browser, versions)
- Screenshots if applicable
- Error messages from console/logs

**Template**:
```markdown
**Description**
Brief description of the bug

**Steps to Reproduce**
1. Go to '...'
2. Click on '...'
3. See error

**Expected Behavior**
What should happen

**Actual Behavior**
What actually happens

**Environment**
- OS: [e.g., Windows 10]
- Browser: [e.g., Chrome 120]
- Docker version: [e.g., 24.0.0]

**Screenshots**
If applicable

**Additional Context**
Any other relevant information
```

### Feature Requests

Include:
- Clear title
- Problem it solves
- Proposed solution
- Alternative solutions considered
- Additional context

## Code Review Process

### What Reviewers Look For

- [ ] Code follows style guidelines
- [ ] Changes are well-tested
- [ ] Documentation is updated
- [ ] No unnecessary changes
- [ ] Clear commit messages
- [ ] No breaking changes (or documented)

### Response Time

- Expect initial review within 48 hours
- Be patient with feedback
- Address review comments promptly

## Getting Help

### Questions?

- Check existing documentation first
- Search closed issues
- Ask in GitHub Discussions
- Email: support@example.com

### Stuck?

- Review SETUP.md troubleshooting
- Check docker-compose logs
- Ask for help in your PR

## Recognition

Contributors will be:
- Listed in CONTRIBUTORS.md
- Mentioned in release notes
- Acknowledged in documentation

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing! 🎉
