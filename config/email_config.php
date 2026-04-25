<?php
// Email Configuration File
// This is the TEACHER'S email account that SENDS absence notifications to students

// Email Configuration - Using Gmail (teacher sender account)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'dhakalrajesh532@gmail.com');
define('MAIL_PASSWORD', 'your-gmail-app-password');
define('MAIL_ENCRYPTION', 'tls'); // tls for 587, ssl for 465

// Alternative: Outlook/Hotmail SMTP
// Uncomment these lines and comment out Gmail above if using Outlook
/*
define('MAIL_HOST', 'smtp-mail.outlook.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-outlook-email@outlook.com');
define('MAIL_PASSWORD', 'your-outlook-password');
*/

// Alternative: Yahoo SMTP
// Uncomment these lines and comment out Gmail above if using Yahoo
/*
define('MAIL_HOST', 'smtp.mail.yahoo.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-yahoo-email@yahoo.com');
define('MAIL_PASSWORD', 'your-yahoo-app-password');
*/
define('MAIL_FROM_EMAIL', 'dhakalrajesh532@gmail.com');
define('MAIL_FROM_NAME', 'Student Management System');

function is_mail_configured() {
	$username = trim((string)MAIL_USERNAME);
	$password = trim((string)MAIL_PASSWORD);

	if ($username === '' || $password === '') {
		return false;
	}

	$placeholderValues = [
		'your-email@gmail.com',
		'your-gmail@gmail.com',
		'your-outlook-email@outlook.com',
		'your-yahoo-email@yahoo.com',
		'your-password',
		'your-app-password',
		'your-gmail-app-password',
		'your-outlook-app-password',
		'your-yahoo-app-password'
	];

	if (in_array(strtolower($username), array_map('strtolower', $placeholderValues), true)) {
		return false;
	}

	if (in_array(strtolower($password), array_map('strtolower', $placeholderValues), true)) {
		return false;
	}

	return true;
}

function get_mail_encryption() {
	$enc = strtolower(trim((string)MAIL_ENCRYPTION));
	if ($enc === 'ssl' || (int)MAIL_PORT === 465) {
		return 'ssl';
	}
	return 'tls';
}

// ⚠️ REQUIRED SETUP (DO THIS FIRST):
// 
// 1. For Gmail/Outlook/Yahoo, use an App Password if provider requires it.
//    - Gmail: https://myaccount.google.com/security
//    - Outlook: https://account.live.com/proofs/manage
//    - Yahoo: https://login.yahoo.com/account/security
//
// 2. Create/generate an app password for "Mail".
//
// 3. Update fields above:
//    MAIL_USERNAME = sender email account
//    MAIL_PASSWORD = app password (or provider SMTP password)
//
// 4. Prefer app password over normal account password.
//
// 5. Test by creating a student with an email, marking them absent, and save attendance
?>

