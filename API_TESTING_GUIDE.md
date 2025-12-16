# API Testing Guide - ToDoEase

## Setup Testing
1. Pastikan Laravel server berjalan:
   ```bash
   php artisan serve
   ```
   Atau gunakan Laragon (http://localhost/ToDoEase/public)

2. Gunakan Postman, Thunder Client, atau Insomnia

---

## 1. Register User
**Endpoint:** `POST /api/register`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (JSON):**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "User registered successfully. Please verify your email with the OTP code sent.",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "is_verified": false
        },
        "otp_code": "123456"
    }
}
```

**📧 Cek email di:** `rakanhibrizi00@gmail.com` untuk OTP code

---

## 2. Verify OTP
**Endpoint:** `POST /api/verify-otp`

**Body (JSON):**
```json
{
    "email": "john@example.com",
    "otp_code": "123456"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Email verified successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "is_verified": true
        },
        "access_token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxx",
        "token_type": "Bearer"
    }
}
```

---

## 3. Resend OTP
**Endpoint:** `POST /api/resend-otp`

**Body (JSON):**
```json
{
    "email": "john@example.com"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "OTP code has been resent",
    "data": {
        "otp_code": "654321"
    }
}
```

---

## 4. Login
**Endpoint:** `POST /api/login`

**Body (JSON):**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "is_verified": true
        },
        "access_token": "2|xxxxxxxxxxxxxxxxxxxxxxxxxxx",
        "token_type": "Bearer"
    }
}
```

**Error Response - Not Verified (403):**
```json
{
    "success": false,
    "message": "Please verify your email first",
    "data": {
        "is_verified": false,
        "email": "john@example.com"
    }
}
```

---

## 5. Get User Info (Protected)
**Endpoint:** `GET /api/me`

**Headers:**
```
Authorization: Bearer {your_token}
Accept: application/json
```

**Success Response (200):**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "is_verified": true
        }
    }
}
```

---

## 6. Logout (Protected)
**Endpoint:** `POST /api/logout`

**Headers:**
```
Authorization: Bearer {your_token}
Accept: application/json
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Logout successful"
}
```

---

## Testing Flow:
1. ✅ **Register** → Dapatkan OTP (cek email atau response)
2. ✅ **Verify OTP** → Dapatkan access token
3. ✅ **Login** → Dapatkan access token baru
4. ✅ **Get Me** → Test protected route dengan token
5. ✅ **Logout** → Hapus token

---

## Error Responses:

### Validation Error (422)
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "email": ["The email has already been taken."]
    }
}
```

### Unauthorized (401)
```json
{
    "message": "Unauthenticated."
}
```

---

## Tips:
- Server URL jika pakai `php artisan serve`: `http://127.0.0.1:8000`
- Server URL jika pakai Laragon: `http://localhost/ToDoEase/public`
- OTP expired dalam 10 menit
- Email akan dikirim ke inbox Gmail Anda
- Save token setelah login untuk request berikutnya
