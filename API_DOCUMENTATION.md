# ToDoEase API Documentation

**Base URL:** `http://127.0.0.1:8000/api`

---

## 🔐 Authentication Endpoints

### 1. Register
**Endpoint:** `POST /api/register`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201 Created):**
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

**Error (422):**
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "email": ["The email has already been taken."]
    }
}
```

---

### 2. Verify OTP
**Endpoint:** `POST /api/verify-otp`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "email": "john@example.com",
    "otp_code": "123456"
}
```

**Response (200 OK):**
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
        "access_token": "1|abcdefghijklmnopqrstuvwxyz",
        "token_type": "Bearer"
    }
}
```

**Error (400):**
```json
{
    "success": false,
    "message": "Invalid OTP code"
}
```

---

### 3. Resend OTP
**Endpoint:** `POST /api/resend-otp`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "email": "john@example.com"
}
```

**Response (200 OK):**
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

### 4. Login
**Endpoint:** `POST /api/login`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200 OK):**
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
        "access_token": "2|abcdefghijklmnopqrstuvwxyz",
        "token_type": "Bearer"
    }
}
```

**Error (403) - Not Verified:**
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

### 5. Get User Info
**Endpoint:** `GET /api/me`

**Headers:**
```
Authorization: Bearer {access_token}
Accept: application/json
```

**Response (200 OK):**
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

### 6. Logout
**Endpoint:** `POST /api/logout`

**Headers:**
```
Authorization: Bearer {access_token}
Accept: application/json
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Logout successful"
}
```

---

## 📝 Task Endpoints (Auth Required)

### 7. Get All Tasks
**Endpoint:** `GET /api/tasks`

**Headers:**
```
Authorization: Bearer {access_token}
Accept: application/json
```

**Response (200 OK):**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "title": "Finish project",
            "description": "Complete the API documentation",
            "priority": "high",
            "due_date": "2025-12-31",
            "completed": false,
            "created_at": "2025-12-16T10:00:00.000000Z",
            "updated_at": "2025-12-16T10:00:00.000000Z"
        },
        {
            "id": 2,
            "user_id": 1,
            "title": "Review code",
            "description": null,
            "priority": "medium",
            "due_date": "2025-12-20",
            "completed": true,
            "created_at": "2025-12-15T09:00:00.000000Z",
            "updated_at": "2025-12-16T11:00:00.000000Z"
        }
    ]
}
```

---

### 8. Create Task
**Endpoint:** `POST /api/tasks`

**Headers:**
```
Authorization: Bearer {access_token}
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "title": "Learn Kotlin",
    "description": "Study Android development with Kotlin",
    "priority": "high",
    "due_date": "2025-12-25"
}
```

**Response (201 Created):**
```json
{
    "success": true,
    "message": "Task created",
    "data": {
        "id": 3,
        "user_id": 1,
        "title": "Learn Kotlin",
        "description": "Study Android development with Kotlin",
        "priority": "high",
        "due_date": "2025-12-25",
        "completed": false,
        "created_at": "2025-12-16T12:00:00.000000Z",
        "updated_at": "2025-12-16T12:00:00.000000Z"
    }
}
```

**Error (422):**
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "title": ["The title field is required."]
    }
}
```

---

### 9. Get Single Task
**Endpoint:** `GET /api/tasks/{task_id}`

**Headers:**
```
Authorization: Bearer {access_token}
Accept: application/json
```

**Response (200 OK):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "user_id": 1,
        "title": "Finish project",
        "description": "Complete the API documentation",
        "priority": "high",
        "due_date": "2025-12-31",
        "completed": false,
        "created_at": "2025-12-16T10:00:00.000000Z",
        "updated_at": "2025-12-16T10:00:00.000000Z"
    }
}
```

**Error (404):**
```json
{
    "success": false,
    "message": "Not found"
}
```

---

### 10. Update Task (PUT)
**Endpoint:** `PUT /api/tasks/{task_id}`

**Headers:**
```
Authorization: Bearer {access_token}
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "title": "Updated title",
    "description": "Updated description",
    "priority": "medium",
    "due_date": "2025-12-28",
    "completed": true
}
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Task updated",
    "data": {
        "id": 1,
        "user_id": 1,
        "title": "Updated title",
        "description": "Updated description",
        "priority": "medium",
        "due_date": "2025-12-28",
        "completed": true,
        "created_at": "2025-12-16T10:00:00.000000Z",
        "updated_at": "2025-12-16T13:00:00.000000Z"
    }
}
```

---

### 11. Partial Update Task (PATCH)
**Endpoint:** `PATCH /api/tasks/{task_id}`

**Headers:**
```
Authorization: Bearer {access_token}
Content-Type: application/json
Accept: application/json
```

**Request Body (Example - Mark Complete):**
```json
{
    "completed": true
}
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Task updated",
    "data": {
        "id": 1,
        "user_id": 1,
        "title": "Finish project",
        "description": "Complete the API documentation",
        "priority": "high",
        "due_date": "2025-12-31",
        "completed": true,
        "created_at": "2025-12-16T10:00:00.000000Z",
        "updated_at": "2025-12-16T14:00:00.000000Z"
    }
}
```

---

### 12. Delete Task
**Endpoint:** `DELETE /api/tasks/{task_id}`

**Headers:**
```
Authorization: Bearer {access_token}
Accept: application/json
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Task deleted"
}
```

**Error (404):**
```json
{
    "success": false,
    "message": "Not found"
}
```

---

## 💡 Quotes Endpoint (Public - No Auth)

### 13. Get Random Quote
**Endpoint:** `GET /api/quotes/random`

**Headers:**
```
Accept: application/json
```

**Response (200 OK):**
```json
{
    "success": true,
    "data": {
        "text": "The secret of getting ahead is getting started.",
        "author": "Mark Twain"
    }
}
```

**Note:** If external API fails, returns local fallback quotes.

---

## 📊 Data Types & Validation

### Task Fields:
- **title** (string, required, max 255 chars)
- **description** (string, optional)
- **priority** (enum: low, medium, high; default: medium)
- **due_date** (date, optional, format: YYYY-MM-DD)
- **completed** (boolean, default: false)

### Priority Levels:
- `low` - Low priority
- `medium` - Medium priority (default)
- `high` - High priority

---

## 🔑 Token Usage

All protected endpoints require the `Authorization` header:
```
Authorization: Bearer {access_token}
```

Token is obtained from:
- `/api/verify-otp` - After OTP verification
- `/api/login` - After successful login

---

## ⚠️ Common Errors

| HTTP Status | Meaning |
|---|---|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request (invalid OTP, etc.) |
| 401 | Unauthorized (missing/invalid token) |
| 403 | Forbidden (email not verified) |
| 404 | Not Found (task doesn't exist) |
| 422 | Validation Error |
| 503 | Service Unavailable |

---

## 🧪 Testing Flow

1. **Register** → Get OTP via email
2. **Verify OTP** → Get access_token
3. **Create Task** → POST /api/tasks
4. **Get Tasks** → GET /api/tasks
5. **Update Task** → PUT /api/tasks/{id}
6. **Get Quote** → GET /api/quotes/random
7. **Logout** → POST /api/logout
