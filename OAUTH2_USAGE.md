# 🎯 OAuth2 Token - Cara Pakai di Aplikasi

## ✅ Token Otomatis Tersimpan Setelah Login

Setelah Anda **login**, OAuth2 JWT token otomatis:
- ✓ Di-generate di backend (Laravel Passport)
- ✓ Disimpan di session PHP
- ✓ **Otomatis masuk ke sessionStorage JavaScript**
- ✓ Tersedia di **SEMUA halaman** aplikasi

---

## 🔍 Cara Cek Token di Browser

### **1. Buka Browser Console (F12)**

Setelah login, buka **Developer Console** dan lihat log:

```
✅ OAuth2 JWT Token active (SHA-256, 30min expiration)
Token length: 846 characters
🔐 OAuth2 Token Info:
  - Length: 846 chars
  - First 50 chars: eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOi...
  - Algorithm: SHA-256
  - Expiration: 30 minutes
```

### **2. Cek Token Manual**

Di console, ketik:
```javascript
// Lihat token
sessionStorage.getItem('api_token')

// Lihat panjang token
sessionStorage.getItem('api_token').length
```

---

## 🧪 Cara Pakai Token untuk API Calls

### **Metode 1: Menggunakan Helper Function (RECOMMENDED)**

Helper function `apiCall()` sudah tersedia di semua halaman:

```javascript
// GET request
const user = await apiCall('/api/user');
console.log(user);

// POST request
const data = await apiCall('/api/journals', {
    method: 'POST',
    body: JSON.stringify({
        sleep_time: '22:00',
        wake_time: '06:00'
    })
});
```

### **Metode 2: Manual dengan fetch()**

```javascript
const token = sessionStorage.getItem('api_token');

fetch('/api/user', {
    headers: {
        'Authorization': 'Bearer ' + token,
        'Accept': 'application/json'
    }
})
.then(response => response.json())
.then(data => console.log(data));
```

---

## 🎮 Test di Token Checker Dashboard

Buka: **http://127.0.0.1:8001/token-checker**

Dashboard ini menyediakan:
- ✅ Check Session Token
- ✅ Refresh Database Tokens  
- ✅ Test Public API
- ✅ Test Protected API
- ✅ Clear Token

---

## 📊 Token Info

| Property | Value |
|----------|-------|
| **Algorithm** | SHA-256 |
| **Expiration** | 30 minutes |
| **Storage** | sessionStorage (JavaScript) + Session (PHP) |
| **Format** | JWT (JSON Web Token) |
| **Length** | ~800-900 characters |

---

## ⚡ Quick Test

Setelah login, coba di Console:

```javascript
// Test 1: Cek token ada
console.log('Token exists:', !!sessionStorage.getItem('api_token'));

// Test 2: Test API protected
apiCall('/api/user').then(console.log);

// Test 3: Check token info
fetch('/api/check-tokens')
  .then(r => r.json())
  .then(console.log);
```

---

## 🔄 Token Lifecycle

1. **Login** → Token di-generate (30 min expiry)
2. **Token disimpan** → Session PHP + sessionStorage JS
3. **Token tersedia** → Di semua halaman (dashboard, journal, reports, users)
4. **30 menit kemudian** → Token expire otomatis
5. **Login lagi** → Token baru di-generate

---

## 💡 Tips

- Token **otomatis available** di console setiap page
- Gunakan `apiCall()` helper untuk kemudahan
- Token expire setelah **30 menit** (sesuai requirement)
- Check logs dengan `tail -f storage/logs/laravel.log`

---

**🎉 OAuth2 sudah terintegrasi dengan aplikasi!** Token otomatis sync di seluruh halaman setelah login.
