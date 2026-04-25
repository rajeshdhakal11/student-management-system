# Email Configuration Setup Guide

The student management system can now send absence notifications to students via email.

## Setup Steps (REQUIRED)

### 1. Enable 2-Factor Authentication on Google Account
- Go to: https://myaccount.google.com/
- Click on "Security" in left sidebar
- Enable "2-Step Verification"

### 2. Generate Gmail App Password
- Go to: https://myaccount.google.com/apppasswords
- Select "Mail" and "Windows Computer" (or your device)
- Google will generate a 16-character app password
- Copy this password (it will only show once)

### 3. Update Email Configuration
Open: `config/email_config.php`

Replace these lines with your credentials:
```php
define('MAIL_USERNAME', 'your-actual-email@gmail.com');  // Your Gmail address
define('MAIL_PASSWORD', 'xxxx-xxxx-xxxx-xxxx');          // 16-char app password from step 2
```

Example:
```php
define('MAIL_USERNAME', 'john.doe@gmail.com');
define('MAIL_PASSWORD', 'abcd-efgh-ijkl-mnop');
```

### 4. Test Email System
1. Go to Teacher Dashboard → Mark Attendance
2. Select at least one student as "Absent"
3. Save Attendance
4. Check the success message for email status:
   - ✅ "Emails sent to X student(s)" = Success
   - ❌ "Email Sending Errors:" = Check the error messages

## Common Issues

**"Login failed for user 'your-email@gmail.com'"**
- Make sure you're using an **App Password**, not your regular Gmail password
- App passwords are only generated if 2-Factor Authentication is enabled

**"SMTP connection refused"**
- Check internet connection
- Gmail SMTP might be blocked by firewall
- Try changing MAIL_PORT to 465 instead of 587 in email_config.php

**Emails still not received?**
- Verify student email addresses in the database are correct
- Check student's spam/junk folder
- Enable "Less secure app access" as backup (not recommended)

## Example Working Configuration

```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'schooladmin@gmail.com');
define('MAIL_PASSWORD', 'hhab-cpxy-wekd-bjmn');
```

Once configured, the system will automatically send emails to students marked as "Absent" with:
- Student name
- Date of absence
- Student phone number
- Management contact
