import { useState, useEffect } from 'react'

interface DashboardStats {
  todaySales: number
  totalProducts: number
  lowStockItems: number
  pendingSync: number
}

export default function AdminDashboard() {
  const [stats, setStats] = useState<DashboardStats>({
    todaySales: 0,
    totalProducts: 0,
    lowStockItems: 0,
    pendingSync: 0,
  })

  useEffect(() => {
    loadDashboardStats()
  }, [])

  const loadDashboardStats = async () => {
    setStats({
      todaySales: 1250.50,
      totalProducts: 342,
      lowStockItems: 12,
      pendingSync: 3,
    })
  }

  return (
    <div className="admin-dashboard">
      <header className="page-header">
        <h1>Admin Dashboard</h1>
        <a href="/checkout" className="nav-link">← Back to Checkout</a>
      </header>

      <div className="dashboard-container">
        <div className="stats-grid">
          <div className="stat-card">
            <h3>Today's Sales</h3>
            <p className="stat-value">${stats.todaySales.toFixed(2)}</p>
          </div>
          
          <div className="stat-card">
            <h3>Total Products</h3>
            <p className="stat-value">{stats.totalProducts}</p>
          </div>
          
          <div className="stat-card">
            <h3>Low Stock Items</h3>
            <p className="stat-value warning">{stats.lowStockItems}</p>
          </div>
          
          <div className="stat-card">
            <h3>Pending Sync</h3>
            <p className="stat-value">{stats.pendingSync}</p>
          </div>
        </div>

        <div className="quick-actions">
          <h2>Quick Actions</h2>
          <div className="action-buttons">
            <button className="action-btn">View Reports</button>
            <button className="action-btn">Manage Users</button>
            <button className="action-btn">Store Settings</button>
            <button className="action-btn">Force Sync</button>
          </div>
        </div>
      </div>
    </div>
  )
}
