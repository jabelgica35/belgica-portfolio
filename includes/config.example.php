<?php
/**
 * LOCAL USE: copy this file to config.php and fill in your Supabase details.
 * (Online on Render you set these as Environment Variables instead.)
 *
 * Supabase dashboard -> your project -> "Connect" button -> "Session pooler".
 * The connection string looks like:
 *   postgresql://postgres.abcdefghijklmnop:[YOUR-PASSWORD]@aws-0-ap-southeast-1.pooler.supabase.com:5432/postgres
 *                \_______ DB_USER ________/                \______________ DB_HOST ________________/
 */
define('DB_HOST', 'aws-0-ap-southeast-1.pooler.supabase.com');
define('DB_USER', 'postgres.YOUR_PROJECT_REF');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD');
