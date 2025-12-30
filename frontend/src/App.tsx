import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom'
import { useThemeStore } from './store/themeStore'
import CheckoutPage from './pages/CheckoutPage'
import InventoryPage from './pages/InventoryPage'
import AdminDashboard from './pages/AdminDashboard'
import './styles/App.css'

function App() {
  const { theme } = useThemeStore()

  return (
    <div className={`app ${theme}`}>
      <Router>
        <Routes>
          <Route path="/" element={<Navigate to="/checkout" replace />} />
          <Route path="/checkout" element={<CheckoutPage />} />
          <Route path="/inventory" element={<InventoryPage />} />
          <Route path="/admin" element={<AdminDashboard />} />
        </Routes>
      </Router>
    </div>
  )
}

export default App
