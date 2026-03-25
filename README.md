# Dating App Backend API

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <strong>Complete Laravel REST API for Modern Dating Applications</strong>
</p>

## Overview

This is a fully-featured Laravel backend API designed specifically for dating applications. It provides all the essential features needed to power a modern dating platform, from user authentication and profile management to real-time messaging and premium features.

## Features

### Authentication

- User registration and login with email/password
- JWT token-based authentication using Laravel Sanctum
- Email verification and password reset functionality
- Secure session management

### User Profiles

- Complete profile management with photos
- Bio, location, and preference settings
- Photo upload with main photo selection
- Age, gender, and distance-based discovery
- Profile visit tracking

### Swiping & Matching

- Like, pass, and super like functionality
- Automatic match creation on mutual likes
- Swipe history and undo feature (within 24 hours)
- Match management and conversation listing

### Messaging

- Real-time messaging between matched users
- Read receipts and message status tracking
- Conversation management
- Message type support (text, images, GIFs)

### Premium Features

- Subscription management (monthly, yearly, lifetime)
- Premium benefits: incognito mode, see who liked you
- Profile boosts for increased visibility
- Enhanced discovery features

### Notifications

- System notifications for matches, messages, profile views
- Read/unread status management
- User notification preferences
- Real-time notification delivery

### Visitor Tracking

- Profile visit analytics
- Visitor statistics and history
- Anonymous browsing support

### Boost Features

- Profile boosts for 10x visibility
- Super likes with daily limits
- Boost history and status tracking

## Tech Stack

- **Backend Framework**: Laravel 13.x
- **Authentication**: Laravel Sanctum
- **Database**: MySQL with Eloquent ORM
- **File Storage**: Laravel Storage
- **Validation**: Laravel Validation
- **API Documentation**: Comprehensive REST API

## Requirements

- PHP 8.3+
- MySQL 8.0+
- Composer
- Laravel dependencies

## Quick Start

### 1. Clone and Install

```bash
git clone <repository-url>
cd dating-backend
composer install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dating_backend
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Database Setup

```bash
php artisan migrate
```

### 4. Start the Server

```bash
php artisan serve --host=0.0.0.0 --port=8001
```

The API will be available at `http://localhost:8001/api/v1`

## API Documentation

Complete API documentation is available in [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)

### Base URL

```
http://localhost:8001/api/v1
```

### Authentication

All protected endpoints require a Bearer token:

```
Authorization: Bearer {token}
```

### Key Endpoints

| Feature           | Endpoint                         | Method |
| ----------------- | -------------------------------- | ------ |
| Register          | `/auth/register`                 | POST   |
| Login             | `/auth/login`                    | POST   |
| Get Profile       | `/users/profile`                 | GET    |
| Update Profile    | `/users/profile`                 | PUT    |
| Upload Photo      | `/users/profile/photo`           | POST   |
| Discover Users    | `/users/discover`                | GET    |
| Swipe User        | `/swipes`                        | POST   |
| Get Matches       | `/matches`                       | GET    |
| Send Message      | `/messages/conversation/{match}` | POST   |
| Get Notifications | `/notifications`                 | GET    |
| Subscribe Premium | `/premium/subscribe`             | POST   |
| Activate Boost    | `/boost/activate`                | POST   |

## Database Schema

The application uses 9 main tables:

- **users** - User accounts and profiles
- **photos** - User profile photos
- **swipes** - User swipe actions
- **dating_matches** - Matched user pairs
- **messages** - Chat messages between matches
- **notifications** - System notifications
- **visitors** - Profile visit tracking
- **boosts** - Profile boost history
- **premium_subscriptions** - Premium subscription records

## Development

### Running Tests

```bash
php artisan test
```

### Code Style

```bash
php artisan pint
```

### Database Seeding

```bash
php artisan db:seed
```

## Project Structure

```
app/
├── Http/Controllers/
│   ├── Auth/
│   ├── User/
│   ├── Swipe/
│   ├── Match/
│   ├── Message/
│   ├── Premium/
│   ├── Notification/
│   ├── Visitor/
│   └── Boost/
├── Models/
└── ...

database/
├── migrations/
└── seeders/

routes/
└── api.php

storage/
└── app/public/photos/
```

## Security Features

- JWT token authentication
- Input validation and sanitization
- SQL injection prevention
- XSS protection
- CORS configuration
- Rate limiting ready

## Performance Optimizations

- Database indexing on frequently queried columns
- Efficient relationship loading
- Optimized queries with proper joins
- Image upload size limits
- Pagination for large datasets

## Frontend Integration

This API is designed to work seamlessly with modern frontend frameworks:

- React Native / React
- Vue.js / Nuxt.js
- Angular
- Flutter
- Swift/Kotlin native apps

The API returns consistent JSON responses perfect for mobile and web applications.

## Example Usage

### Register a User

```bash
curl -X POST http://localhost:8001/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "birth_date": "1990-01-01",
    "gender": "male"
  }'
```

### Login

```bash
curl -X POST http://localhost:8001/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions:

- Check the [API Documentation](./API_DOCUMENTATION.md)
- Review the code comments
- Create an issue for bugs or feature requests

---

**Built with ❤️ using Laravel**
