# Dating App API Documentation

## Base URL
```
http://localhost:8001/api/v1
```

## Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer {token}
```

## Endpoints

### Authentication

#### Register
```
POST /auth/register
```
**Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+1234567890",
  "birth_date": "1990-01-01",
  "gender": "male"
}
```

#### Login
```
POST /auth/login
```
**Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

#### Logout
```
POST /auth/logout
```
**Headers:** `Authorization: Bearer {token}`

#### Get Current User
```
GET /auth/me
```
**Headers:** `Authorization: Bearer {token}`

### User Profiles

#### Get Profile
```
GET /users/profile
```
**Headers:** `Authorization: Bearer {token}`

#### Update Profile
```
PUT /users/profile
```
**Headers:** `Authorization: Bearer {token}`
**Body:**
```json
{
  "name": "John Doe",
  "bio": "Software developer",
  "location": "New York",
  "latitude": 40.7128,
  "longitude": -74.0060,
  "max_distance": 50,
  "age_preference": "25-35",
  "gender_preference": "female"
}
```

#### Upload Photo
```
POST /users/profile/photo
```
**Headers:** `Authorization: Bearer {token}`
**Body:** `multipart/form-data`
- `photo`: Image file (max 2MB)
- `is_main`: Boolean (optional)

#### Discover Users
```
GET /users/discover
```
**Headers:** `Authorization: Bearer {token}`

### Swipes

#### Swipe User
```
POST /swipes
```
**Headers:** `Authorization: Bearer {token}`
**Body:**
```json
{
  "swiped_id": 123,
  "type": "like" // or "pass", "super_like"
}
```

#### Swipe History
```
GET /swipes/history
```
**Headers:** `Authorization: Bearer {token}`

### Matches

#### Get Matches
```
GET /matches
```
**Headers:** `Authorization: Bearer {token}`

#### Get Conversations
```
GET /matches/conversations
```
**Headers:** `Authorization: Bearer {token}`

#### Unmatch
```
POST /matches/{match}/unmatch
```
**Headers:** `Authorization: Bearer {token}`

### Messages

#### Get Conversations
```
GET /messages/conversations
```
**Headers:** `Authorization: Bearer {token}`

#### Get Conversation Messages
```
GET /messages/conversation/{match}
```
**Headers:** `Authorization: Bearer {token}`

#### Send Message
```
POST /messages/conversation/{match}
```
**Headers:** `Authorization: Bearer {token}`
**Body:**
```json
{
  "content": "Hello there!",
  "type": "text"
}
```

#### Unread Count
```
GET /messages/unread-count
```
**Headers:** `Authorization: Bearer {token}`

### Premium Features

#### Get Plans
```
GET /premium/plans
```

#### Subscribe
```
POST /premium/subscribe
```
**Headers:** `Authorization: Bearer {token}`
**Body:**
```json
{
  "plan": "monthly", // or "yearly", "lifetime"
  "payment_method": "credit_card",
  "transaction_id": "txn_123456"
}
```

#### Current Subscription
```
GET /premium/subscription
```
**Headers:** `Authorization: Bearer {token}`

#### Premium Features Status
```
GET /premium-users/features
```
**Headers:** `Authorization: Bearer {token}`

### Notifications

#### Get Notifications
```
GET /notifications
```
**Headers:** `Authorization: Bearer {token}`

#### Mark as Read
```
PUT /notifications/{notification}/read
```
**Headers:** `Authorization: Bearer {token}`

#### Unread Count
```
GET /notifications/unread-count
```
**Headers:** `Authorization: Bearer {token}`

### Visitors

#### Get Profile Visitors
```
GET /visitors/profile-visitors
```
**Headers:** `Authorization: Bearer {token}`

#### Track Visit
```
POST /visitors/track
```
**Headers:** `Authorization: Bearer {token}`
**Body:**
```json
{
  "visited_id": 123
}
```

### Boost Features

#### Activate Boost
```
POST /boost/activate
```
**Headers:** `Authorization: Bearer {token}`
**Body:**
```json
{
  "type": "profile_boost" // or "super_like"
}
```

#### Boost Status
```
GET /boost/status
```
**Headers:** `Authorization: Bearer {token}`

#### Available Boosts
```
GET /boost/available
```
**Headers:** `Authorization: Bearer {token}`

## Error Responses

All endpoints return consistent error responses:

### Validation Error (422)
```json
{
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### Unauthorized (401)
```json
{
  "message": "Unauthorized"
}
```

### Not Found (404)
```json
{
  "message": "Resource not found"
}
```

### Server Error (500)
```json
{
  "message": "Internal server error"
}
```

## Data Models

### User
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+1234567890",
  "birth_date": "1990-01-01",
  "gender": "male",
  "bio": "Software developer",
  "location": "New York",
  "latitude": 40.7128,
  "longitude": -74.0060,
  "max_distance": 50,
  "age_preference": "25-35",
  "gender_preference": "female",
  "is_premium": false,
  "is_incognito": false,
  "super_likes_remaining": 5,
  "boosts_remaining": 1,
  "is_active": true,
  "is_verified": false,
  "photos": [
    {
      "id": 1,
      "path": "photos/user1_1.jpg",
      "is_main": true,
      "order": 0,
      "url": "http://localhost:8001/storage/photos/user1_1.jpg"
    }
  ]
}
```

### Match
```json
{
  "id": 1,
  "user1_id": 1,
  "user2_id": 2,
  "matched_at": "2024-01-01T12:00:00Z",
  "matched_user": {
    "id": 2,
    "name": "Jane Doe",
    "photos": [...]
  }
}
```

### Message
```json
{
  "id": 1,
  "sender_id": 1,
  "receiver_id": 2,
  "match_id": 1,
  "content": "Hello there!",
  "type": "text",
  "is_read": false,
  "read_at": null,
  "created_at": "2024-01-01T12:00:00Z",
  "sender": {
    "id": 1,
    "name": "John Doe"
  }
}
```

## Features Implemented

✅ **Authentication**
- User registration and login
- Token-based authentication with Laravel Sanctum
- Password reset and email verification

✅ **User Profiles**
- Complete profile management
- Photo upload and management
- Discovery algorithm with preferences
- Profile viewing and visit tracking

✅ **Swiping System**
- Like, pass, and super like functionality
- Match creation on mutual likes
- Swipe history and undo functionality

✅ **Matching**
- Match management
- Conversation listing
- Unmatch functionality

✅ **Messaging**
- Real-time messaging between matches
- Read receipts
- Conversation management

✅ **Premium Features**
- Subscription management
- Premium benefits (incognito mode, see who liked you)
- Payment integration ready

✅ **Notifications**
- System notifications for matches, messages, profile views
- Read/unread status
- Notification preferences

✅ **Visitor Tracking**
- Profile visit tracking
- Visitor statistics
- Visit history

✅ **Boost Features**
- Profile boosts for increased visibility
- Super likes
- Boost history and status

## Setup Instructions

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure database
4. Run `php artisan migrate`
5. Run `php artisan serve`
6. API is available at `http://localhost:8001/api/v1`

## Testing

You can test the API using tools like Postman or cURL. Start by registering a user, then use the returned token for authenticated requests.
