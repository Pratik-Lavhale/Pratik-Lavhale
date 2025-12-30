import { useState } from 'react'
import { useThemeStore } from '../store/themeStore'

interface CartItem {
  id: string
  name: string
  size: string
  color: string
  price: number
  quantity: number
}

export default function CheckoutPage() {
  const { theme, toggleTheme } = useThemeStore()
  const [cart, setCart] = useState<CartItem[]>([])
  const [scannerActive, setScannerActive] = useState(false)

  const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0)

  const handleBarcodeScan = (barcode: string) => {
    console.log('Scanned:', barcode)
  }

  return (
    <div className="checkout-page">
      <header className="page-header">
        <h1>POS Checkout</h1>
        <button onClick={toggleTheme} className="theme-toggle">
          {theme === 'light' ? '🌙' : '☀️'}
        </button>
      </header>

      <div className="checkout-container">
        <div className="scanner-section">
          <button 
            onClick={() => setScannerActive(!scannerActive)}
            className="scanner-toggle"
          >
            {scannerActive ? 'Stop Scanner' : 'Start Scanner'}
          </button>
          {scannerActive && (
            <div id="scanner-container" className="scanner-viewport">
              Scanner will be initialized here
            </div>
          )}
        </div>

        <div className="cart-section">
          <h2>Cart</h2>
          {cart.length === 0 ? (
            <p className="empty-cart">Cart is empty. Scan items to begin.</p>
          ) : (
            <>
              <ul className="cart-items">
                {cart.map((item) => (
                  <li key={item.id} className="cart-item">
                    <div>
                      <strong>{item.name}</strong>
                      <span className="item-details">
                        {item.size} | {item.color}
                      </span>
                    </div>
                    <div className="item-pricing">
                      <span>{item.quantity}x</span>
                      <span>${item.price.toFixed(2)}</span>
                    </div>
                  </li>
                ))}
              </ul>
              <div className="cart-total">
                <strong>Total:</strong>
                <strong>${total.toFixed(2)}</strong>
              </div>
              <button className="checkout-button">Complete Sale</button>
            </>
          )}
        </div>
      </div>
    </div>
  )
}
