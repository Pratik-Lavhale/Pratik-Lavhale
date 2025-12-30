import { useState, useEffect } from 'react'
import { getDB } from '../services/db'

interface Product {
  id: string
  sku: string
  name: string
  category: string
  variants: Array<{
    id: string
    size: string
    color: string
    quantity: number
  }>
}

export default function InventoryPage() {
  const [products, setProducts] = useState<Product[]>([])
  const [searchTerm, setSearchTerm] = useState('')

  useEffect(() => {
    loadProducts()
  }, [])

  const loadProducts = async () => {
    const db = await getDB()
    const allProducts = await db.getAll('products')
    setProducts(allProducts as any)
  }

  const filteredProducts = products.filter(p =>
    p.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    p.sku.toLowerCase().includes(searchTerm.toLowerCase())
  )

  return (
    <div className="inventory-page">
      <header className="page-header">
        <h1>Inventory Management</h1>
        <a href="/checkout" className="nav-link">← Back to Checkout</a>
      </header>

      <div className="inventory-container">
        <div className="search-bar">
          <input
            type="text"
            placeholder="Search by name or SKU..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
          />
        </div>

        <div className="products-grid">
          {filteredProducts.length === 0 ? (
            <p>No products found. Sync with server to load inventory.</p>
          ) : (
            filteredProducts.map((product) => (
              <div key={product.id} className="product-card">
                <h3>{product.name}</h3>
                <p className="product-sku">SKU: {product.sku}</p>
                <p className="product-category">{product.category}</p>
                <div className="product-variants">
                  {product.variants.map((variant) => (
                    <div key={variant.id} className="variant">
                      <span>{variant.size} | {variant.color}</span>
                      <span className="quantity">Qty: {variant.quantity}</span>
                    </div>
                  ))}
                </div>
              </div>
            ))
          )}
        </div>
      </div>
    </div>
  )
}
