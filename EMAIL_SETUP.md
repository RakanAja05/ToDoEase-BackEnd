# Email Configuration Guide

## Setup Mail Configuration in .env

Update your `.env` file with one of the following configurations:

### Option 1: Mailtrap (Recommended for Development/Testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@todoease.com"
MAIL_FROM_NAME="ToDoEase"
```

**How to get Mailtrap credentials:**
1. Sign up at https://mailtrap.io (Free)
2. Go to Email Testing > Inboxes
3. Copy the SMTP credentials

---

### Option 2: Gmail SMTP
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="ToDoEase"
```

**How to setup Gmail:**
1. Go to Google Account Settings
2. Enable 2-Step Verification
3. Generate App Password: https://myaccount.google.com/apppasswords
4. Use the 16-character app password in MAIL_PASSWORD

---

### Option 3: SendGrid
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your_sendgrid_api_key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@todoease.com"
MAIL_FROM_NAME="ToDoEase"
```

**How to setup SendGrid:**
1. Sign up at https://sendgrid.com
2. Create an API Key
3. Use "apikey" as username and API key as password

---

### Option 4: Mailgun
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-api-key
MAIL_FROM_ADDRESS="noreply@todoease.com"
MAIL_FROM_NAME="ToDoEase"
```

---

## Current Configuration (Log Only - for testing)
Your current `.env` has:
```env
MAIL_MAILER=log
```
This means emails are saved to `storage/logs/laravel.log` instead of being sent. Good for local testing!

---

## After Configuration

1. **Clear config cache:**
```bash
php artisan config:clear
```

2. **Test email sending:**
```bash
php artisan tinker
```
Then run:
```php
Mail::raw('Test email', function($message) {
    $message->to('test@example.com')->subject('Test');
});
```

3. **Check logs:**
```bash
tail -f storage/logs/laravel.log
```

---

## Queue Setup (Optional - Recommended for Production)

To send emails in background:

1. **Update .env:**
```env
QUEUE_CONNECTION=database
```

2. **Run migration:**
```bash
php artisan queue:table
php artisan migrate
```

3. **Update OtpMail to implement ShouldQueue:**
```php
class OtpMail extends Mailable implements ShouldQueue
```

4. **Run queue worker:**
```bash
php artisan queue:work
```

---

## Notes:
- For development: Use **Mailtrap** or **log** driver
- For production: Use **Gmail**, **SendGrid**, or **Mailgun**
- Always use environment variables, never hardcode credentials
- Test email delivery before deploying to production
