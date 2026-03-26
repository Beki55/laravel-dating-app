# Email Setup Guide for Dating App

## Current Status: ✅ WORKING

The email system is now configured and working! OTP emails are being sent successfully.

## Testing the Registration Flow

1. **Register a new user:**

```bash
curl -X POST http://localhost:8001/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "your-email@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "birth_date": "1990-01-01",
    "gender": "male"
  }'
```

2. **Check the logs for OTP:**

```bash
tail -f storage/logs/laravel.log
```

3. **Verify the email with OTP:**

```bash
curl -X POST http://localhost:8001/api/v1/auth/verify-email \
  -H "Content-Type: application/json" \
  -d '{
    "email": "your-email@example.com",
    "otp": "123456"
  }'
```

## Production Email Configuration

For production deployment, update your `.env` file with real email credentials:

### Option 1: Gmail SMTP

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail-address@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-gmail-address@gmail.com
MAIL_FROM_NAME="Dating App"
```

### Option 2: Mailtrap (Development)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@datingapp.com
MAIL_FROM_NAME="Dating App"
```

### Option 3: Other SMTP Providers

Configure with your provider's SMTP settings.

## Gmail Setup Instructions

1. **Enable 2-Factor Authentication** on your Google Account
2. **Generate App Password** at https://myaccount.google.com/apppasswords
3. **Use the 16-character app password** (NOT your regular password)

## Email Template

The OTP email includes:

- Professional dating app branding
- Clear OTP code display
- Expiration information
- Security notice

## Security Features

- OTP expires after 10 minutes
- Each email gets a unique OTP
- Previous OTPs are invalidated
- Email verification required before login

## Troubleshooting

If emails aren't sending:

1. Check `.env` configuration
2. Run `php artisan app:test-email` to test configuration
3. Check `storage/logs/laravel.log` for errors
4. Ensure SMTP credentials are correct
