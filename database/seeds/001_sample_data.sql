USE apparel_pos;

-- Insert sample store
INSERT INTO stores (id, name, location, timezone) VALUES
('store-001', 'Downtown Store', '123 Main St, City', 'America/New_York');

-- Insert sample roles
INSERT INTO roles (id, name, permissions) VALUES
('role-001', 'admin', '["all"]'),
('role-002', 'manager', '["sales", "inventory", "reports"]'),
('role-003', 'cashier', '["sales"]');

-- Insert sample users (password: password123)
INSERT INTO users (id, email, password_hash, role, store_id) VALUES
('user-001', 'admin@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'store-001'),
('user-002', 'manager@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 'store-001'),
('user-003', 'cashier@store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier', 'store-001');

-- Insert sample products
INSERT INTO products (id, sku, name, category, store_id) VALUES
('prod-001', 'TSHIRT-001', 'Basic T-Shirt', 'Shirts', 'store-001'),
('prod-002', 'JEANS-001', 'Classic Denim Jeans', 'Pants', 'store-001'),
('prod-003', 'HOODIE-001', 'Pullover Hoodie', 'Outerwear', 'store-001');

-- Insert sample product variants
INSERT INTO product_variants (id, product_id, size, color, sku) VALUES
('variant-001', 'prod-001', 'S', 'White', 'TSHIRT-001-S-WHITE'),
('variant-002', 'prod-001', 'M', 'White', 'TSHIRT-001-M-WHITE'),
('variant-003', 'prod-001', 'L', 'White', 'TSHIRT-001-L-WHITE'),
('variant-004', 'prod-001', 'S', 'Black', 'TSHIRT-001-S-BLACK'),
('variant-005', 'prod-001', 'M', 'Black', 'TSHIRT-001-M-BLACK'),
('variant-006', 'prod-002', '30', 'Blue', 'JEANS-001-30-BLUE'),
('variant-007', 'prod-002', '32', 'Blue', 'JEANS-001-32-BLUE'),
('variant-008', 'prod-002', '34', 'Blue', 'JEANS-001-34-BLUE'),
('variant-009', 'prod-003', 'M', 'Gray', 'HOODIE-001-M-GRAY'),
('variant-010', 'prod-003', 'L', 'Gray', 'HOODIE-001-L-GRAY');

-- Insert sample inventory
INSERT INTO inventory (id, variant_id, store_id, quantity) VALUES
('inv-001', 'variant-001', 'store-001', 25),
('inv-002', 'variant-002', 'store-001', 30),
('inv-003', 'variant-003', 'store-001', 20),
('inv-004', 'variant-004', 'store-001', 15),
('inv-005', 'variant-005', 'store-001', 22),
('inv-006', 'variant-006', 'store-001', 18),
('inv-007', 'variant-007', 'store-001', 25),
('inv-008', 'variant-008', 'store-001', 12),
('inv-009', 'variant-009', 'store-001', 30),
('inv-010', 'variant-010', 'store-001', 28);

-- Insert sample customers
INSERT INTO customers (id, email, phone, name, loyalty_points, store_id) VALUES
('cust-001', 'john@example.com', '555-0101', 'John Doe', 150, 'store-001'),
('cust-002', 'jane@example.com', '555-0102', 'Jane Smith', 220, 'store-001'),
('cust-003', null, '555-0103', 'Bob Johnson', 50, 'store-001');

-- Insert sample sync log
INSERT INTO sync_logs (id, store_id, status) VALUES
('sync-001', 'store-001', 'success');
