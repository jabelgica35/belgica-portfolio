<?php
/**
 * Database connection to Supabase (PostgreSQL) using PDO.
 * Shared by the public site and the admin dashboard.
 *
 * Credentials are read from (first match wins):
 *   1. includes/config.php            (local use; git-ignored)
 *   2. environment variables          (online hosting, e.g. Render)
 *        DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
 *
 * The first time the site runs, it creates the portfolio_db schema,
 * all tables and sample data automatically (from database.sql).
 */
if (file_exists(__DIR__ . '/config.php')) {
    require __DIR__ . '/config.php';
}
foreach ([
    'DB_HOST'    => '',
    'DB_PORT'    => '5432',
    'DB_NAME'    => 'postgres',
    'DB_USER'    => '',
    'DB_PASS'    => '',
    'DB_SCHEMA'  => 'portfolio_db',
    'DB_SSLMODE' => 'require',        // Supabase needs SSL
    'APP_TZ'     => 'Asia/Manila',
] as $key => $default) {
    if (!defined($key)) {
        $env = getenv($key);
        define($key, ($env !== false && $env !== '') ? $env : $default);
    }
}
date_default_timezone_set(APP_TZ);

/** Friendly full-page message for setup problems. */
function setup_error(string $title, string $html): void
{
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>Setup</title><style>'
       . 'body{font-family:system-ui,Segoe UI,Arial;background:#f4f6fb;display:grid;place-items:center;min-height:100vh;margin:0;padding:16px}'
       . '.box{background:#fff;max-width:560px;padding:30px;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.08);line-height:1.6}'
       . 'h2{margin-top:0;color:#dc2626}code{background:#eef2ff;padding:2px 6px;border-radius:5px}small{color:#6b7280}</style></head>'
       . '<body><div class="box"><h2>' . $title . '</h2>' . $html . '</div></body></html>';
    exit;
}

if (!extension_loaded('pdo_pgsql')) {
    setup_error('PostgreSQL support is missing in PHP',
        '<p>This PHP does not have the <code>pdo_pgsql</code> extension, so it cannot talk to Supabase.</p>'
      . '<p><b>Mac:</b> run the site with Homebrew PHP instead of XAMPP (see <code>START-HERE.txt</code>).<br>'
      . '<b>Windows XAMPP:</b> enable <code>extension=pdo_pgsql</code> in php.ini and restart Apache.</p>');
}

if (DB_HOST === '' || DB_USER === '' || DB_PASS === '') {
    setup_error('Supabase is not connected yet',
        '<p>Copy <code>includes/config.example.php</code> to <code>includes/config.php</code> and fill in your '
      . 'Supabase <b>Session pooler</b> details (Supabase dashboard &rarr; <b>Connect</b>).</p>'
      . '<p><small>Online (Render): set the DB_HOST, DB_USER and DB_PASS environment variables instead.</small></p>');
}

// 1. Connect
try {
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s;sslmode=%s', DB_HOST, DB_PORT, DB_NAME, DB_SSLMODE);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw on DB errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,                  // real server-side prepared statements
    ]);
} catch (PDOException $e) {
    setup_error('Cannot connect to Supabase',
        '<p>Check the host, user and password in your config. Use the <b>Session pooler</b> values from '
      . 'Supabase &rarr; Connect (user looks like <code>postgres.yourprojectref</code>).</p>'
      . '<p><small>Details: ' . htmlspecialchars($e->getMessage()) . '</small></p>');
}

// 2. Auto-install the schema, tables and sample data on first run
$schema = preg_replace('/[^a-z0-9_]/i', '', DB_SCHEMA);
try {
    $exists = $pdo->query("SELECT to_regclass('$schema.personal_info') IS NOT NULL")->fetchColumn();
    if (!$exists) {
        $sql = file_get_contents(__DIR__ . '/../database.sql');
        if ($schema !== 'portfolio_db') {
            $sql = str_replace('portfolio_db', $schema, $sql);
        }
        $pdo->exec($sql);
    }
    $pdo->exec('SET search_path TO ' . $schema);
    $pdo->exec("SET TIME ZONE '" . preg_replace('/[^A-Za-z_\/+\-0-9]/', '', APP_TZ) . "'");
} catch (PDOException $e) {
    setup_error('Database setup failed',
        '<p>The site could not create its tables. You can run <code>database.sql</code> yourself in '
      . 'Supabase &rarr; SQL Editor, then refresh.</p><p><small>Details: ' . htmlspecialchars($e->getMessage()) . '</small></p>');
}

/** Escape output for HTML (prevents XSS). */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
