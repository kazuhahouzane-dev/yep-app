<?php

// Simple scheduler runner for Windows
while (true) {
    // Run the cleanup command
    $output = shell_exec('php artisan posts:cleanup 2>&1');
    echo "[" . date('Y-m-d H:i:s') . "] " . trim($output) . "\n";
    
    // Sleep for 5 minutes (300 seconds)
    sleep(300);
}
