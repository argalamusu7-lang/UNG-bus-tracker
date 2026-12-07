<?php
// ==========================================
// KONFIGURASI DATABASE (Dibaca dari Railway Variables)
// ==========================================
// Railway secara otomatis membuat variabel MYSQLHOST, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE
define('DB_HOST', getenv('MYSQLHOST') ?: 'mysql.railway.internal');
define('DB_USER', getenv('MYSQLUSER') ?: 'root');
define('DB_PASS', getenv('MYSQLPASSWORD') ?: '');
define('DB_NAME', getenv('MYSQLDATABASE') ?: 'railway');

// ==========================================
// KONFIGURASI APLIKASI
// ==========================================
define('APP_NAME', 'UNG Bus Tracker');

// GANTI URL INI DENGAN URL RAILWAY ANDA
define('BASE_URL', getenv('BASE_URL') ?: 'https://ung-bus-tracker-production-1a4516ef.up.railway.app/');

// ==========================================
// KONFIGURASI TELEGRAM BOT
// ==========================================
define('TELEGRAM_TOKEN', getenv('TELEGRAM_TOKEN') ?: '');

// ==========================================
// KONFIGURASI EMAIL (RESEND API)
// ==========================================
// Karena Railway memblokir SMTP Gmail, kita gunakan Resend
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.resend.com');
define('SMTP_USER', getenv('SMTP_USER') ?: 'resend');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));

define('MAIL_FROM', getenv('MAIL_FROM') ?: 'onboarding@resend.dev'); // Gunakan domain terverifikasi jika ada
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'UNG Bus Tracker');

// ==========================================
// KONFIGURASI GOOGLE OAUTH
// ==========================================
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '248007382193-d27ocmrcv4k3pt63hnbi07iljpg6hnss.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
?>
