import { openDB, DBSchema, IDBPDatabase } from 'idb'

interface POSDatabase extends DBSchema {
  products: {
    key: string
    value: {
      id: string
      sku: string
      name: string
      category: string
      variants: Array<{
        id: string
        size: string
        color: string
        sku: string
        price: number
        quantity: number
      }>
      createdAt: string
      updatedAt: string
      syncStatus: 'synced' | 'pending' | 'error'
    }
    indexes: { 'by-sku': string; 'by-sync-status': string }
  }
  sales: {
    key: string
    value: {
      id: string
      storeId: string
      userId: string
      items: Array<{
        variantId: string
        quantity: number
        price: number
        discount: number
      }>
      total: number
      tax: number
      discount: number
      paymentMethod: string
      createdAt: string
      syncStatus: 'synced' | 'pending' | 'error'
    }
    indexes: { 'by-sync-status': string; 'by-date': string }
  }
  customers: {
    key: string
    value: {
      id: string
      email: string
      phone: string
      name: string
      loyaltyPoints: number
      createdAt: string
      syncStatus: 'synced' | 'pending' | 'error'
    }
    indexes: { 'by-email': string; 'by-phone': string }
  }
  syncQueue: {
    key: string
    value: {
      id: string
      type: 'sale' | 'inventory' | 'customer'
      action: 'create' | 'update' | 'delete'
      data: any
      timestamp: string
      retries: number
      error?: string
    }
    indexes: { 'by-timestamp': string; 'by-type': string }
  }
}

let dbInstance: IDBPDatabase<POSDatabase> | null = null

export async function getDB(): Promise<IDBPDatabase<POSDatabase>> {
  if (dbInstance) {
    return dbInstance
  }

  dbInstance = await openDB<POSDatabase>('apparel-pos-db', 1, {
    upgrade(db) {
      const productStore = db.createObjectStore('products', { keyPath: 'id' })
      productStore.createIndex('by-sku', 'sku', { unique: true })
      productStore.createIndex('by-sync-status', 'syncStatus')

      const salesStore = db.createObjectStore('sales', { keyPath: 'id' })
      salesStore.createIndex('by-sync-status', 'syncStatus')
      salesStore.createIndex('by-date', 'createdAt')

      const customerStore = db.createObjectStore('customers', { keyPath: 'id' })
      customerStore.createIndex('by-email', 'email')
      customerStore.createIndex('by-phone', 'phone')

      const syncQueueStore = db.createObjectStore('syncQueue', { keyPath: 'id' })
      syncQueueStore.createIndex('by-timestamp', 'timestamp')
      syncQueueStore.createIndex('by-type', 'type')
    },
  })

  return dbInstance
}

export async function addToSyncQueue(
  type: 'sale' | 'inventory' | 'customer',
  action: 'create' | 'update' | 'delete',
  data: any
) {
  const db = await getDB()
  const id = `${type}-${action}-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`
  
  await db.add('syncQueue', {
    id,
    type,
    action,
    data,
    timestamp: new Date().toISOString(),
    retries: 0,
  })

  return id
}

export async function getSyncQueue() {
  const db = await getDB()
  return db.getAll('syncQueue')
}

export async function removeSyncQueueItem(id: string) {
  const db = await getDB()
  await db.delete('syncQueue', id)
}

export async function clearAllData() {
  const db = await getDB()
  const tx = db.transaction(['products', 'sales', 'customers', 'syncQueue'], 'readwrite')
  
  await Promise.all([
    tx.objectStore('products').clear(),
    tx.objectStore('sales').clear(),
    tx.objectStore('customers').clear(),
    tx.objectStore('syncQueue').clear(),
  ])
  
  await tx.done
}
