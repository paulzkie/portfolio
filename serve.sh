#!/bin/bash
# Start PHP built-in server with router script for clean URLs

cd "$(dirname "$0")"

# Router script
cat > router.php << 'EOF'
<?php
$requested = $_SERVER['REQUEST_URI'];
$file = __DIR__ . '/public' . $requested;

// If it's a real file, serve it
if (is_file($file)) {
    return false;
}

// Otherwise, route everything to index.php
if (php_sapi_name() == 'cli-server') {
    include __DIR__ . '/public/index.php';
}
EOF

# Start the server
php -S localhost:8080 router.php
