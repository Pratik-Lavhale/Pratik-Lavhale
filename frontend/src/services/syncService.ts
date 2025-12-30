import { getSyncQueue, removeSyncQueueItem } from './db'
import { apiClient } from './api'

export async function syncOfflineData() {
  if (!navigator.onLine) {
    console.log('Cannot sync: offline')
    return
  }

  const queue = await getSyncQueue()
  console.log(`Syncing ${queue.length} items...`)

  for (const item of queue) {
    try {
      let endpoint = ''
      
      switch (item.type) {
        case 'sale':
          endpoint = '/api/v1/sales'
          break
        case 'inventory':
          endpoint = '/api/v1/inventory'
          break
        case 'customer':
          endpoint = '/api/v1/customers'
          break
      }

      if (item.action === 'create') {
        await apiClient.post(endpoint, item.data)
      } else if (item.action === 'update') {
        await apiClient.put(`${endpoint}/${item.data.id}`, item.data)
      } else if (item.action === 'delete') {
        await apiClient.delete(`${endpoint}/${item.data.id}`)
      }

      await removeSyncQueueItem(item.id)
      console.log(`Synced ${item.type} ${item.action}`)
    } catch (error) {
      console.error(`Failed to sync ${item.type} ${item.action}:`, error)
    }
  }
}

if ('serviceWorker' in navigator && 'sync' in ServiceWorkerRegistration.prototype) {
  window.addEventListener('online', () => {
    navigator.serviceWorker.ready.then((registration: any) => {
      return registration.sync.register('sync-offline-data')
    })
  })
}

setInterval(() => {
  if (navigator.onLine) {
    syncOfflineData()
  }
}, 60000)
