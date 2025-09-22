// إعداد Firebase للمشاركة المباشرة للمواقع
const firebaseConfig = {
  // يمكنك استخدام Firebase مجاناً أو استخدام حل بديل
  // هذا مثال على الإعداد - ستحتاج لإنشاء مشروع Firebase
  apiKey: "your-api-key",
  authDomain: "your-project.firebaseapp.com",
  databaseURL: "https://your-project-default-rtdb.firebaseio.com/",
  projectId: "your-project",
  storageBucket: "your-project.appspot.com",
  messagingSenderId: "123456789",
  appId: "your-app-id"
};

// حل بديل باستخدام localStorage مع محاكاة المشاركة
class SharedLocationService {
  constructor() {
    this.storageKey = 'shared_locations';
    this.usersKey = 'active_users';
    this.updateInterval = 5000; // 5 ثوان
    this.userTimeout = 30000; // 30 ثانية قبل اعتبار المستخدم غير نشط
    
    // محاولة استخدام BroadcastChannel للمشاركة بين التبويبات
    this.broadcastChannel = null;
    try {
      this.broadcastChannel = new BroadcastChannel('location_updates');
      this.broadcastChannel.onmessage = (event) => {
        this.handleBroadcastMessage(event.data);
      };
    } catch (e) {
      console.log('BroadcastChannel غير مدعوم');
    }
    
    this.callbacks = [];
    this.startPeriodicCleanup();
  }

  // إضافة مستمع للتحديثات
  onLocationUpdate(callback) {
    this.callbacks.push(callback);
  }

  // حفظ موقع المستخدم
  saveLocation(userId, lat, lon, role, additionalData = {}) {
    const locations = this.getLocations();
    const timestamp = Date.now();
    
    // تحديث أو إضافة موقع المستخدم
    const userLocation = {
      user_id: userId,
      lat: lat,
      lon: lon,
      role: role,
      timestamp: timestamp,
      lastSeen: timestamp,
      ...additionalData
    };
    
    // إزالة الموقع القديم للمستخدم
    const filteredLocations = locations.filter(loc => loc.user_id !== userId);
    filteredLocations.push(userLocation);
    
    // حفظ في localStorage
    localStorage.setItem(this.storageKey, JSON.stringify(filteredLocations));
    
    // إرسال عبر BroadcastChannel
    if (this.broadcastChannel) {
      this.broadcastChannel.postMessage({
        type: 'location_update',
        data: userLocation
      });
    }
    
    // تشغيل callbacks
    this.notifyCallbacks(filteredLocations);
    
    return true;
  }

  // جلب جميع المواقع
  getLocations() {
    try {
      const stored = localStorage.getItem(this.storageKey);
      if (!stored) return [];
      
      const locations = JSON.parse(stored);
      const now = Date.now();
      
      // فلترة المواقع القديمة (أكثر من 30 ثانية)
      const activeLocations = locations.filter(loc => {
        return (now - loc.lastSeen) < this.userTimeout;
      });
      
      // تحديث localStorage إذا تم حذف مواقع قديمة
      if (activeLocations.length !== locations.length) {
        localStorage.setItem(this.storageKey, JSON.stringify(activeLocations));
      }
      
      return activeLocations;
    } catch (e) {
      console.error('خطأ في جلب المواقع:', e);
      return [];
    }
  }

  // معالجة رسائل البث
  handleBroadcastMessage(data) {
    if (data.type === 'location_update') {
      const locations = this.getLocations();
      this.notifyCallbacks(locations);
    }
  }

  // إشعار جميع المستمعين
  notifyCallbacks(locations) {
    this.callbacks.forEach(callback => {
      try {
        callback(locations);
      } catch (e) {
        console.error('خطأ في callback:', e);
      }
    });
  }

  // تنظيف دوري للمواقع القديمة
  startPeriodicCleanup() {
    setInterval(() => {
      this.getLocations(); // سيقوم بالتنظيف تلقائياً
    }, this.updateInterval);
  }

  // حذف موقع مستخدم معين
  removeUser(userId) {
    const locations = this.getLocations();
    const filteredLocations = locations.filter(loc => loc.user_id !== userId);
    localStorage.setItem(this.storageKey, JSON.stringify(filteredLocations));
    
    if (this.broadcastChannel) {
      this.broadcastChannel.postMessage({
        type: 'user_removed',
        userId: userId
      });
    }
    
    this.notifyCallbacks(filteredLocations);
  }

  // مسح جميع البيانات
  clearAllData() {
    localStorage.removeItem(this.storageKey);
    localStorage.removeItem(this.usersKey);
    
    if (this.broadcastChannel) {
      this.broadcastChannel.postMessage({
        type: 'data_cleared'
      });
    }
    
    this.notifyCallbacks([]);
  }

  // إحصائيات
  getStats() {
    const locations = this.getLocations();
    const drivers = locations.filter(loc => loc.role === 'driver');
    const clients = locations.filter(loc => loc.role === 'client');
    
    return {
      total: locations.length,
      drivers: drivers.length,
      clients: clients.length,
      lastUpdate: Math.max(...locations.map(loc => loc.lastSeen), 0)
    };
  }
}

// إنشاء instance مشترك
window.sharedLocationService = new SharedLocationService();
